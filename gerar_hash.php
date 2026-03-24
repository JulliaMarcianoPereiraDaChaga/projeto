<?php
$hash = '';
$senha_digitada = '';
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senha_digitada = $_POST['senha'] ?? '';
    
    if (!empty($senha_digitada)) {
        $hash = password_hash($senha_digitada, PASSWORD_BCRYPT);
        $mensagem = "✅ Hash gerado com sucesso! Copie o código abaixo.";
    } else {
        $mensagem = "❌ Digite uma senha!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerar Hash de Senha</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 20px 25px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
        }
        
        h1 {
            color: #1e3c72;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #1e3c72;
            font-weight: 600;
            font-size: 1rem;
        }
        
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 0.95rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        input[type="password"]:focus,
        input[type="text"]:focus {
            outline: none;
            border-color: #2a5298;
            box-shadow: 0 0 0 3px rgba(42, 82, 152, 0.1);
        }
        
        button {
            width: 100%;
            padding: 0.95rem;
            background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px rgba(42, 82, 152, 0.3);
        }
        
        button:active {
            transform: translateY(-1px);
        }
        
        .mensagem {
            margin-top: 1.5rem;
            padding: 1rem;
            background: #d1fae5;
            color: #065f46;
            border-radius: 8px;
            border-left: 4px solid #10b981;
            font-weight: 500;
        }
        
        .resultado-container {
            margin-top: 1.5rem;
            padding: 1rem;
            background: #f3f4f6;
            border-radius: 8px;
            border: 2px solid #e5e7eb;
        }
        
        .resultado-label {
            color: #1e3c72;
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .resultado {
            padding: 1rem;
            background: white;
            border-radius: 6px;
            word-break: break-all;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            border: 1px solid #d1d5db;
            color: #1f2937;
            line-height: 1.6;
        }
        
        .copy-btn {
            margin-top: 0.75rem;
            padding: 0.6rem 1.2rem;
            background: #10b981;
            width: auto;
            font-size: 0.9rem;
        }
        
        .copy-btn:hover {
            background: #059669;
        }
        
        .info {
            margin-top: 2rem;
            padding: 1rem;
            background: #e0f2fe;
            color: #0c4a6e;
            border-radius: 8px;
            border-left: 4px solid #0284c7;
            font-size: 0.9rem;
            line-height: 1.8;
        }
        
        .info strong {
            display: block;
            margin-bottom: 0.5rem;
        }
        
        .info ol {
            margin-left: 1.5rem;
            margin-top: 0.5rem;
        }
        
        .info li {
            margin-bottom: 0.3rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Gerar Hash de Senha</h1>
        
        <form method="POST" class="form">
            <div class="form-group">
                <label for="senha">Digite a senha que deseja usar:</label>
                <input type="password" id="senha" name="senha" placeholder="Ex: MinhaSenha123" required>
            </div>
            
            <button type="submit">Gerar Hash</button>
        </form>
        
        <?php if (!empty($mensagem)): ?>
            <div class="mensagem">
                <?php echo $mensagem; ?>
            </div>
            
            <?php if (!empty($hash)): ?>
                <div class="resultado-container">
                    <label class="resultado-label">✅ Hash Gerado:</label>
                    <div class="resultado" id="hash-resultado">
                        <?php echo htmlspecialchars($hash); ?>
                    </div>
                    <button type="button" class="copy-btn" onclick="copiarHash()">📋 Copiar Hash</button>
                </div>
                
                <div class="resultado-container">
                    <label class="resultado-label">📝 Sua Senha:</label>
                    <div class="resultado">
                        <?php echo htmlspecialchars($senha_digitada); ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="info">
            <strong>📋 Como usar este hash:</strong>
            <ol>
                <li>Gere o hash acima</li>
                <li>Acesse: <code>http://localhost/phpmyadmin</code></li>
                <li>Vá em: <code>gestao_escolar</code> → <code>usuarios</code></li>
                <li>Clique no lápis (editar) na linha do usuário</li>
                <li>Cole o hash no campo <code>senha</code></li>
                <li>Clique em <code>Salvar</code></li>
                <li>Agora você faz login com a senha que digitou aqui!</li>
            </ol>
        </div>
    </div>
    
    <script>
        function copiarHash() {
            const hash = document.getElementById('hash-resultado').innerText;
            navigator.clipboard.writeText(hash).then(() => {
                alert('✅ Hash copiado para a área de transferência!');
            }).catch(() => {
                alert('❌ Erro ao copiar. Copie manualmente.');
            });
        }
    </script>
</body>
</html>