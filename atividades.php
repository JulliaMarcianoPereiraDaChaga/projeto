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

// Criar atividade (apenas professor)
if ($usuario_tipo === 'professor' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'criar') {
    $titulo = $_POST['titulo'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $prazo = $_POST['prazo'] ?? '';
    $turma = $_POST['turma'] ?? '';

    if (!empty($titulo) && !empty($descricao) && !empty($prazo) && !empty($turma)) {
        $stmt = $conexao->prepare('INSERT INTO atividades (titulo, descricao, prazo, turma, criada_por) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssi', $titulo, $descricao, $prazo, $turma, $usuario_id);
        if ($stmt->execute()) {
            $mensagem = 'Atividade criada com sucesso!';
        } else {
            $erro = 'Erro ao criar atividade.';
        }
        $stmt->close();
    } else {
        $erro = 'Todos os campos são obrigatórios!';
    }
}

// Deletar atividade (apenas professor)
if ($usuario_tipo === 'professor' && isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conexao->prepare('DELETE FROM atividades WHERE id = ? AND criada_por = ?');
    $stmt->bind_param('ii', $id, $usuario_id);
    if ($stmt->execute()) {
        $mensagem = 'Atividade deletada com sucesso!';
    }
    $stmt->close();
}

// Buscar atividades
if ($usuario_tipo === 'aluno') {
    // Aluno vê apenas atividades de sua turma
    $stmt = $conexao->prepare('SELECT u.turma FROM usuarios u WHERE u.id = ?');
    $stmt->bind_param('i', $usuario_id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();
    $turma_aluno = $usuario['turma'];
    
    $stmt = $conexao->prepare('SELECT id, titulo, descricao, prazo, turma FROM atividades WHERE turma = ? ORDER BY prazo ASC');
    $stmt->bind_param('s', $turma_aluno);
} else {
    // Professor/Admin vê todas as atividades
    $stmt = $conexao->prepare('SELECT id, titulo, descricao, prazo, turma FROM atividades ORDER BY prazo ASC');
}

$stmt->execute();
$atividades = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividades - Gestão Escolar</title>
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
        <h1>✅ Atividades</h1>

        <?php if ($mensagem): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($mensagem); ?></div>
        <?php endif; ?>

        <?php if ($erro): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <?php if ($usuario_tipo === 'professor'): ?>
        <div class="form-container">
            <h2>📝 Criar Nova Atividade</h2>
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

                <div class="form-group">
                    <label for="turma">Turma:</label>
                    <input type="text" id="turma" name="turma" placeholder="Ex: 9º A" required>
                </div>

                <div class="form-group">
                    <label for="prazo">Prazo:</label>
                    <input type="date" id="prazo" name="prazo" required>
                </div>

                <button type="submit" class="btn btn-primary">Criar Atividade</button>
            </form>
        </div>
        <?php endif; ?>

        <div class="atividades-list">
            <h2>Lista de Atividades</h2>
            <?php
            if ($atividades->num_rows > 0) {
                while ($atividade = $atividades->fetch_assoc()) {
                    $prazo = date('d/m/Y', strtotime($atividade['prazo']));
                    $prazo_obj = new DateTime($atividade['prazo']);
                    $hoje = new DateTime();
                    $atrasada = $prazo_obj < $hoje ? 'class="atrasada"' : '';
                    
                    echo "
                    <div class='atividade-card' $atrasada>
                        <h3>" . htmlspecialchars($atividade['titulo']) . "</h3>
                        <p>" . htmlspecialchars($atividade['descricao']) . "</p>
                        <p><strong>Turma:</strong> {$atividade['turma']}</p>
                        <p><strong>Prazo:</strong> $prazo</p>";
                    
                    if ($usuario_tipo === 'professor') {
                        echo "
                        <div class='actions'>
                            <a href='atividades.php?delete={$atividade['id']}' class='btn btn-danger btn-small' onclick='return confirm(\"Tem certeza?\")'>Deletar</a>
                        </div>";
                    }
                    echo "</div>";
                }
            } else {
                echo "<p>Nenhuma atividade cadastrada.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>