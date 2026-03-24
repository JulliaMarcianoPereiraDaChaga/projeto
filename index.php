<?php
session_start();

// Se já está logado, redireciona para o dashboard
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão Escolar - Bem-vindo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container-home">
        <div class="box-welcome">
            <h1>📚 Sistema de Gestão Escolar</h1>
            <p>Bem-vindo! Acesse o sistema para gerenciar informações acadêmicas.</p>
            
            <div class="button-group">
                <a href="login.php" class="btn btn-primary">Login</a>
                <a href="cadastro.php" class="btn btn-secondary">Cadastro</a>
            </div>

            <div class="info-box">
                <h3>Credenciais de Teste:</h3>
                <p><strong>Admin:</strong> admin@escola.com | Senha: 123</p>
            
            </div>
        </div>
    </div>
</body>
</html>