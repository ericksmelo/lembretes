<?php
require_once '../includes/config.php';
checkLogin();

$pdo = getConnection();

// Estatísticas
$stmt = $pdo->query("SELECT COUNT(*) as total FROM pessoas");
$totalPessoas = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM lembrete");
$totalLembretes = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM lembrete WHERE data >= CURDATE() AND enviado = 0");
$lembretesPendentes = $stmt->fetch()['total'];

// Próximos lembretes
$stmt = $pdo->query("
    SELECT l.*, p.nome, p.telefone
    FROM lembrete l
    INNER JOIN pessoas p ON l.pessoa_id = p.id
    WHERE l.data >= CURDATE() AND l.enviado = 0
    ORDER BY l.data ASC, l.hora ASC
    LIMIT 10
");
$proximosLembretes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Lembretes WhatsApp</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <h1>Dashboard</h1>

        <div class="stats">
            <div class="stat-card">
                <h3><?= $totalPessoas ?></h3>
                <p>Pessoas</p>
            </div>
            <div class="stat-card">
                <h3><?= $totalLembretes ?></h3>
                <p>Total de Lembretes</p>
            </div>
            <div class="stat-card">
                <h3><?= $lembretesPendentes ?></h3>
                <p>Lembretes Pendentes</p>
            </div>
        </div>

        <h2>Próximos Lembretes</h2>
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Pessoa</th>
                    <th>Telefone</th>
                    <th>Anotação</th>
                    <th>Frequência</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($proximosLembretes as $lembrete): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($lembrete['data'])) ?></td>
                    <td><?= date('H:i', strtotime($lembrete['hora'])) ?></td>
                    <td><?= htmlspecialchars($lembrete['nome']) ?></td>
                    <td><?= htmlspecialchars($lembrete['telefone']) ?></td>
                    <td><?= htmlspecialchars($lembrete['anotacao']) ?></td>
                    <td><?= htmlspecialchars($lembrete['frequencia']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($proximosLembretes)): ?>
                <tr>
                    <td colspan="6">Nenhum lembrete pendente</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
