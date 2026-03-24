<?php
include 'includes/conexao.php';

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $confirma_senha = $_POST['confirma_senha'] ?? '';
    $tipo = $_POST['tipo'] ?? 'aluno';
    $turma = ($_POST['turma'] ?? '') ?: null;

    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = 'Nome, email e senha são obrigatórios!';
    } elseif ($senha !== $confirma_senha) {
        $erro = 'As senhas não conferem!';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter no mínimo 6 caracteres!';
    } else {
        // Verificar se email já existe
        $stmt = $conexao->prepare('SELECT id FROM usuarios WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows > 0) {
            $erro = 'Este email já está cadastrado!';
        } else {
            // Criptografar senha
            $senha_hash = password_hash($senha, PASSWORD_BCRYPT);

            // Inserir novo usuário
            $stmt = $conexao->prepare('INSERT INTO usuarios (nome, email, senha, tipo, turma) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('sssss', $nome, $email, $senha_hash, $tipo, $turma);

            if ($stmt->execute()) {
                $sucesso = 'Cadastro realizado com sucesso! Faça login para continuar.';
            } else {
                $erro = 'Erro ao cadastrar. Tente novamente.';
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Gestão Escolar</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container-auth">
        <div class="box-auth">
            <h1>📝 Cadastro</h1>
            
            <?php if ($erro): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>

            <?php if ($sucesso): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($sucesso); ?></div>
            <?php endif; ?>

            <form method="POST" class="form">
                <div class="form-group">
                    <label for="nome">Nome:</label>
                    <input type="text" id="nome" name="nome" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="tipo">Tipo de Usuário:</label>
                    <select id="tipo" name="tipo" required>
                        <option value="aluno">Aluno</option>
                        <option value="professor">Professor</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="turma">Turma (se aluno):</label>
                    <input type="text" id="turma" name="turma" placeholder="Ex: 9º A">
                </div>

                <div class="form-group">
                    <label for="senha">Senha:</label>
                    <input type="password" id="senha" name="senha" required>
                </div>

                <div class="form-group">
                    <label for="confirma_senha">Confirmar Senha:</label>
                    <input type="password" id="confirma_senha" name="confirma_senha" required>
                </div>

                <button type="submit" class="btn btn-primary">Cadastrar</button>
            </form>

            <p>Já tem uma conta? <a href="login.php">Faça login aqui</a></p>
        </div>
    </div>
</body>
</html>