<?php
require_once '../includes/config.php';
checkLogin();

$pdo = getConnection();
$success = '';
$error = '';

// Adicionar/Editar lembrete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $pessoa_id = $_POST['pessoa_id'] ?? null;
    $anotacao = trim($_POST['anotacao'] ?? '');
    $data = $_POST['data'] ?? '';
    $hora = $_POST['hora'] ?? '08:00';
    $dia_recorrente = $_POST['dia_recorrente'] ?? null;
    $frequencia = $_POST['frequencia'] ?? 'unica';

    if (empty($pessoa_id) || empty($anotacao) || empty($data) || empty($hora)) {
        $error = 'Pessoa, anotação, data e hora são obrigatórios';
    } else {
        if ($id) {
            // Editar
            $stmt = $pdo->prepare("UPDATE lembrete SET pessoa_id = ?, anotacao = ?, data = ?, hora = ?, dia_recorrente = ?, frequencia = ? WHERE id = ?");
            $stmt->execute([$pessoa_id, $anotacao, $data, $hora, $dia_recorrente ?: null, $frequencia, $id]);
            $success = 'Lembrete atualizado com sucesso!';
        } else {
            // Adicionar
            $stmt = $pdo->prepare("INSERT INTO lembrete (pessoa_id, anotacao, data, hora, dia_recorrente, frequencia) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$pessoa_id, $anotacao, $data, $hora, $dia_recorrente ?: null, $frequencia]);
            $success = 'Lembrete adicionado com sucesso!';
        }
    }
}

// Deletar lembrete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM lembrete WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $success = 'Lembrete deletado com sucesso!';
}

// Buscar lembrete para editar
$editLembrete = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM lembrete WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editLembrete = $stmt->fetch();
}

// Listar pessoas para o select
$stmt = $pdo->query("SELECT * FROM pessoas ORDER BY nome ASC");
$pessoas = $stmt->fetchAll();

// Listar lembretes
$stmt = $pdo->query("
    SELECT l.*, p.nome, p.telefone
    FROM lembrete l
    INNER JOIN pessoas p ON l.pessoa_id = p.id
    ORDER BY l.data DESC
");
$lembretes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembretes - Lembretes WhatsApp</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <h1>Gerenciar Lembretes</h1>

        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="form-box">
            <h2><?= $editLembrete ? 'Editar Lembrete' : 'Adicionar Lembrete' ?></h2>
            <form method="POST">
                <?php if ($editLembrete): ?>
                    <input type="hidden" name="id" value="<?= $editLembrete['id'] ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label>Pessoa:</label>
                    <select name="pessoa_id" required>
                        <option value="">Selecione uma pessoa</option>
                        <?php foreach ($pessoas as $pessoa): ?>
                            <option value="<?= $pessoa['id'] ?>" <?= ($editLembrete && $editLembrete['pessoa_id'] == $pessoa['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($pessoa['nome']) ?> - <?= htmlspecialchars($pessoa['telefone']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Anotação:</label>
                    <textarea name="anotacao" rows="3" required><?= $editLembrete['anotacao'] ?? '' ?></textarea>
                </div>
                <div class="form-group">
                    <label>Data:</label>
                    <input type="date" name="data" value="<?= $editLembrete['data'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Hora:</label>
                    <input type="time" name="hora" value="<?= $editLembrete['hora'] ?? '08:00' ?>" required>
                </div>
                <div class="form-group">
                    <label>Frequência:</label>
                    <select name="frequencia" id="frequencia">
                        <option value="unica" <?= ($editLembrete && $editLembrete['frequencia'] == 'unica') ? 'selected' : '' ?>>Única</option>
                        <option value="diaria" <?= ($editLembrete && $editLembrete['frequencia'] == 'diaria') ? 'selected' : '' ?>>Diária</option>
                        <option value="semanal" <?= ($editLembrete && $editLembrete['frequencia'] == 'semanal') ? 'selected' : '' ?>>Semanal</option>
                        <option value="mensal" <?= ($editLembrete && $editLembrete['frequencia'] == 'mensal') ? 'selected' : '' ?>>Mensal</option>
                    </select>
                </div>
                <div class="form-group" id="dia-recorrente-group" style="display: none;">
                    <label>Dia Recorrente (1-31):</label>
                    <input type="number" name="dia_recorrente" min="1" max="31" value="<?= $editLembrete['dia_recorrente'] ?? '' ?>">
                    <small>Para recorrência mensal, informe o dia do mês</small>
                </div>
                <button type="submit"><?= $editLembrete ? 'Atualizar' : 'Adicionar' ?></button>
                <?php if ($editLembrete): ?>
                    <a href="/lembretes.php" class="btn-secondary">Cancelar</a>
                <?php endif; ?>
            </form>
        </div>

        <h2>Lista de Lembretes</h2>
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Pessoa</th>
                    <th>Anotação</th>
                    <th>Frequência</th>
                    <th>Dia Recorrente</th>
                    <th>Enviado</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lembretes as $lembrete): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($lembrete['data'])) ?></td>
                    <td><?= date('H:i', strtotime($lembrete['hora'])) ?></td>
                    <td><?= htmlspecialchars($lembrete['nome']) ?></td>
                    <td><?= htmlspecialchars($lembrete['anotacao']) ?></td>
                    <td><?= htmlspecialchars($lembrete['frequencia']) ?></td>
                    <td><?= $lembrete['dia_recorrente'] ?? '-' ?></td>
                    <td><?= $lembrete['enviado'] ? 'Sim' : 'Não' ?></td>
                    <td>
                        <a href="?edit=<?= $lembrete['id'] ?>" class="btn-edit">Editar</a>
                        <a href="?delete=<?= $lembrete['id'] ?>" class="btn-delete" onclick="return confirm('Tem certeza que deseja deletar?')">Deletar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($lembretes)): ?>
                <tr>
                    <td colspan="8">Nenhum lembrete cadastrado</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        document.getElementById('frequencia').addEventListener('change', function() {
            const diaRecorrenteGroup = document.getElementById('dia-recorrente-group');
            if (this.value === 'mensal') {
                diaRecorrenteGroup.style.display = 'block';
            } else {
                diaRecorrenteGroup.style.display = 'none';
            }
        });

        // Trigger on load
        if (document.getElementById('frequencia').value === 'mensal') {
            document.getElementById('dia-recorrente-group').style.display = 'block';
        }
    </script>
</body>
</html>
