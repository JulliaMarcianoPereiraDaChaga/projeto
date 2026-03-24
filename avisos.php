<?php
include 'includes/conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$usuario_tipo = $_SESSION['usuario_tipo'];
$usuario_id = $_SESSION['usuario_id'];
$mensagem = '';
$erro = '';

// Apenas admin pode criar/editar/deletar
if ($usuario_tipo === 'administrador') {
    // Criar aviso
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'criar') {
        $titulo = $_POST['titulo'] ?? '';
        $descricao = $_POST['descricao'] ?? '';

        if (!empty($titulo) && !empty($descricao)) {
            $stmt = $conexao->prepare('INSERT INTO avisos (titulo, descricao, criado_por) VALUES (?, ?, ?)');
            $stmt->bind_param('ssi', $titulo, $descricao, $usuario_id);
            if ($stmt->execute()) {
                $mensagem = 'Aviso criado com sucesso!';
            } else {
                $erro = 'Erro ao criar aviso.';
            }
            $stmt->close();
        }
    }

    // Deletar aviso
    if (isset($_GET['delete'])) {
        $id = intval($_GET['delete']);
        $stmt = $conexao->prepare('DELETE FROM avisos WHERE id = ? AND criado_por = ?');
        $stmt->bind_param('ii', $id, $usuario_id);
        if ($stmt->execute()) {
            $mensagem = 'Aviso deletado com sucesso!';
        }
        $stmt->close();
    }
}

// Buscar avisos
$stmt = $conexao->prepare('SELECT id, titulo, descricao, data_publicacao FROM avisos ORDER BY data_publicacao DESC');
$stmt->execute();
$avisos = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avisos - Gestão Escolar</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">📚 Gestão Escolar</div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="avisos.php">Avisos</a></li>
                <li><a href="atividades.php">Atividades</a></li>
                <li><a href="logout.php" class="logout">Sair</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h1>📢 Avisos</h1>

        <?php if ($mensagem): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($mensagem); ?></div>
        <?php endif; ?>

        <?php if ($erro): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <?php if ($usuario_tipo === 'administrador'): ?>
        <div class="form-container">
            <h2>✏️ Criar Novo Aviso</h2>
            <form method="POST" class="form">
                <input type="hidden" name="acao" value="criar">
                
                <div class="form-group">
                    <label for="titulo">Título:</label>
                    <input type="text" id="titulo" name="titulo" required>
                </div>

                <div class="form-group">
                    <label for="descricao">Descrição:</label>
                    <textarea id="descricao" name="descricao" rows="5" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Publicar Aviso</button>
            </form>
        </div>
        <?php endif; ?>

        <div class="avisos-list">
            <h2>Lista de Avisos</h2>
            <?php
            if ($avisos->num_rows > 0) {
                while ($aviso = $avisos->fetch_assoc()) {
                    $data = date('d/m/Y H:i', strtotime($aviso['data_publicacao']));
                    echo "
                    <div class='aviso-card'>
                        <h3>" . htmlspecialchars($aviso['titulo']) . "</h3>
                        <p>" . htmlspecialchars($aviso['descricao']) . "</p>
                        <small>Publicado em: $data</small>";
                    
                    if ($usuario_tipo === 'administrador') {
                        echo "
                        <div class='actions'>
                            <a href='avisos.php?delete={$aviso['id']}' class='btn btn-danger btn-small' onclick='return confirm(\"Tem certeza?\")'>Deletar</a>
                        </div>";
                    }
                    echo "</div>";
                }
            } else {
                echo "<p>Nenhum aviso cadastrado.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>