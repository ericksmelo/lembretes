<?php
require_once '../includes/config.php';
checkLogin();

$pdo = getConnection();
$success = '';
$error = '';

// Adicionar/Editar pessoa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    if (empty($nome) || empty($telefone)) {
        $error = 'Nome e telefone são obrigatórios';
    } else {
        if ($id) {
            // Editar
            $stmt = $pdo->prepare("UPDATE pessoas SET nome = ?, telefone = ? WHERE id = ?");
            $stmt->execute([$nome, $telefone, $id]);
            $success = 'Pessoa atualizada com sucesso!';
        } else {
            // Adicionar
            $stmt = $pdo->prepare("INSERT INTO pessoas (nome, telefone) VALUES (?, ?)");
            $stmt->execute([$nome, $telefone]);
            $success = 'Pessoa adicionada com sucesso!';
        }
    }
}

// Deletar pessoa
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM pessoas WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $success = 'Pessoa deletada com sucesso!';
}

// Buscar pessoa para editar
$editPessoa = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM pessoas WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editPessoa = $stmt->fetch();
}

// Listar pessoas
$stmt = $pdo->query("SELECT * FROM pessoas ORDER BY nome ASC");
$pessoas = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pessoas - Lembretes WhatsApp</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container">
        <h1>Gerenciar Pessoas</h1>

        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="form-box">
            <h2><?= $editPessoa ? 'Editar Pessoa' : 'Adicionar Pessoa' ?></h2>
            <form method="POST">
                <?php if ($editPessoa): ?>
                    <input type="hidden" name="id" value="<?= $editPessoa['id'] ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label>Nome:</label>
                    <input type="text" name="nome" value="<?= $editPessoa['nome'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Telefone:</label>
                    <input type="text" name="telefone" value="<?= $editPessoa['telefone'] ?? '' ?>" required placeholder="5511999999999">
                </div>
                <button type="submit"><?= $editPessoa ? 'Atualizar' : 'Adicionar' ?></button>
                <?php if ($editPessoa): ?>
                    <a href="/pessoas.php" class="btn-secondary">Cancelar</a>
                <?php endif; ?>
            </form>
        </div>

        <h2>Lista de Pessoas</h2>
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pessoas as $pessoa): ?>
                <tr>
                    <td><?= htmlspecialchars($pessoa['nome']) ?></td>
                    <td><?= htmlspecialchars($pessoa['telefone']) ?></td>
                    <td>
                        <a href="?edit=<?= $pessoa['id'] ?>" class="btn-edit">Editar</a>
                        <a href="?delete=<?= $pessoa['id'] ?>" class="btn-delete" onclick="return confirm('Tem certeza que deseja deletar?')">Deletar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($pessoas)): ?>
                <tr>
                    <td colspan="3">Nenhuma pessoa cadastrada</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
