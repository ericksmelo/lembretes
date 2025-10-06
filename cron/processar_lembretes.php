<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/whatsapp.php';

$pdo = getConnection();

// Buscar lembretes do dia e hora atual que ainda não foram enviados
// Verifica lembretes que devem ser enviados na hora atual (com margem de 5 minutos)
$horaAtual = date('H:i:00');
$stmt = $pdo->prepare("
    SELECT l.*, p.nome, p.telefone
    FROM lembrete l
    INNER JOIN pessoas p ON l.pessoa_id = p.id
    WHERE l.data = CURDATE()
    AND l.hora <= :hora_atual
    AND l.enviado = 0
");
$stmt->execute(['hora_atual' => $horaAtual]);

$lembretes = $stmt->fetchAll();

foreach ($lembretes as $lembrete) {
    $mensagem = "🔔 *Lembrete para {$lembrete['nome']}*\n\n";
    $mensagem .= $lembrete['anotacao'];

    if (enviarMensagemWhatsApp($lembrete['telefone'], $mensagem)) {
        // Marcar como enviado
        $updateStmt = $pdo->prepare("UPDATE lembrete SET enviado = 1 WHERE id = ?");
        $updateStmt->execute([$lembrete['id']]);

        // Se for recorrente, criar novo lembrete para a próxima data
        if ($lembrete['frequencia'] !== 'unica') {
            $proximaData = calcularProximaData($lembrete['data'], $lembrete['frequencia'], $lembrete['dia_recorrente']);

            if ($proximaData) {
                $insertStmt = $pdo->prepare("
                    INSERT INTO lembrete (pessoa_id, anotacao, data, hora, dia_recorrente, frequencia, enviado)
                    VALUES (?, ?, ?, ?, ?, ?, 0)
                ");
                $insertStmt->execute([
                    $lembrete['pessoa_id'],
                    $lembrete['anotacao'],
                    $proximaData,
                    $lembrete['hora'],
                    $lembrete['dia_recorrente'],
                    $lembrete['frequencia']
                ]);
            }
        }

        echo "Lembrete enviado para {$lembrete['nome']} ({$lembrete['telefone']})\n";
    } else {
        echo "Erro ao enviar lembrete para {$lembrete['nome']} ({$lembrete['telefone']})\n";
    }
}

echo "Processamento concluído. " . count($lembretes) . " lembretes processados.\n";

function calcularProximaData($dataAtual, $frequencia, $diaRecorrente = null) {
    $data = new DateTime($dataAtual);

    switch ($frequencia) {
        case 'diaria':
            $data->modify('+1 day');
            break;
        case 'semanal':
            $data->modify('+1 week');
            break;
        case 'mensal':
            if ($diaRecorrente) {
                // Próximo mês no dia especificado
                $data->modify('first day of next month');
                $data->setDate($data->format('Y'), $data->format('m'), min($diaRecorrente, $data->format('t')));
            } else {
                $data->modify('+1 month');
            }
            break;
        default:
            return null;
    }

    return $data->format('Y-m-d');
}
