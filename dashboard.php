<?php
include 'includes/conexao.php';

// Verificar se está logado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['usuario_nome'];
$usuario_tipo = $_SESSION['usuario_tipo'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestão Escolar</title>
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
        <div class="dashboard-header">
            <h1>Bem-vindo, <?php echo htmlspecialchars($usuario_nome); ?>! 👋</h1>
            <p>Tipo de usuário: <strong><?php echo ucfirst($usuario_tipo); ?></strong></p>
        </div>

        <div class="dashboard-grid">
            <div class="card">
                <h2>📢 Avisos</h2>
                <p>Acesse e visualize todos os avisos importantes.</p>
                <a href="avisos.php" class="btn btn-primary">Ver Avisos</a>
            </div>

            <div class="card">
                <h2>✅ Atividades</h2>
                <p>Consulte as atividades e prazos.</p>
                <a href="atividades.php" class="btn btn-primary">Ver Atividades</a>
            </div>

            <?php if ($usuario_tipo === 'administrador'): ?>
            <div class="card">
                <h2>⚙️ Administração</h2>
                <p>Gerencie avisos e configurações do sistema.</p>
                <a href="avisos.php?admin=true" class="btn btn-primary">Gerenciar</a>
            </div>
            <?php endif; ?>

            <?php if ($usuario_tipo === 'professor'): ?>
            <div class="card">
                <h2>📝 Criar Atividade</h2>
                <p>Cadastre novas atividades para seus alunos.</p>
                <a href="atividades.php?action=criar" class="btn btn-primary">Criar</a>
            </div>
            <?php endif; ?>
        </div>

        <div class="stats">
            <div class="stat-box">
                <h3>Últimos Avisos</h3>
                <?php
                $stmt = $conexao->prepare('SELECT titulo, data_publicacao FROM avisos ORDER BY data_publicacao DESC LIMIT 3');
                $stmt->execute();
                $resultado = $stmt->get_result();
                
                if ($resultado->num_rows > 0) {
                    while ($aviso = $resultado->fetch_assoc()) {
                        $data = date('d/m/Y', strtotime($aviso['data_publicacao']));
                        echo "<p><strong>{$aviso['titulo']}</strong> - {$data}</p>";
                    }
                } else {
                    echo "<p>Nenhum aviso cadastrado.</p>";
                }
                $stmt->close();
                ?>
            </div>
        </div>
    </div>
</body>
</html>