<?php
include 'includes/conexao.php';

// MUDE AQUI para a senha que você quer
$sua_senha = '123';

// Gerar hash
$hash_senha = password_hash($sua_senha, PASSWORD_BCRYPT);

// Atualizar o admin
$stmt = $conexao->prepare('UPDATE usuarios SET senha = ? WHERE email = ?');
$email = 'admin@escola.com';
$stmt->bind_param('ss', $hash_senha, $email);

if ($stmt->execute()) {
    echo "✅ Senha resetada com sucesso!<br>";
    echo "Email: <strong>admin@escola.com</strong><br>";
    echo "Senha: <strong>$sua_senha</strong><br>";
    echo "<br>";
    echo "⏳ Você será redirecionado em 3 segundos...";
    echo "<script>setTimeout(() => { window.location.href = 'login.php'; }, 3000);</script>";
} else {
    echo "❌ Erro ao resetar: " . $stmt->error;
}

$stmt->close();
?>