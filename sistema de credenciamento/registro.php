<?php
if(!isset($_SESSION)) { session_start(); }

include('conexao.php');

if(isset($_POST['nome']) && isset($_POST['email']) && isset($_POST['senha']) && isset($_POST['confirmar_senha'])) {
    $nome = $mysqli->real_escape_string(trim(strip_tags($_POST['nome'])));
    $email = $mysqli->real_escape_string(trim(strip_tags($_POST['email'])));
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];

    if($senha !== $confirmar_senha) {
        $erro = "As senhas não coincidem!";
    } else {
        $senha_cripto = md5($senha);

        // Verificar se email já existe
        $sql_check = "SELECT * FROM usuarios WHERE email = '$email'";
        $check_query = $mysqli->query($sql_check);

        if($check_query->num_rows > 0) {
            $erro = "E-mail já cadastrado!";
        } else {
            $sql_code = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha_cripto')";

            if($mysqli->query($sql_code)) {
                header("Location: index.php");
                exit();
            } else {
                $erro = "Erro ao cadastrar: " . $mysqli->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Registro - Sistema</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-panel {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.18);
            width: 300px;
            text-align: center;
        }
        h1 {
            color: white;
            margin-bottom: 20px;
        }
        .error {
            color: red;
            margin-bottom: 20px;
        }
        form p {
            margin-bottom: 20px;
        }
        label {
            color: white;
            display: block;
            margin-bottom: 5px;
        }
        input {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-size: 16px;
        }
        input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        button {
            width: 100%;
            padding: 10px;
            background: #ff0000;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
            margin-bottom: 10px;
        }
        button:hover {
            background: #cc0000;
        }
        a {
            color: white;
            text-decoration: none;
            display: block;
            margin-top: 10px;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-panel">
        <h1>Registro</h1>

        <?php if(isset($erro)) echo "<p class='error'>$erro</p>"; ?>

        <form action="" method="POST">
            <p>
                <label>Nome</label>
                <input type="text" name="nome" required placeholder="Seu nome">
            </p>
            <p>
                <label>E-mail</label>
                <input type="email" name="email" required placeholder="seu@email.com">
            </p>
            <p>
                <label>Senha</label>
                <input type="password" name="senha" required placeholder="******">
            </p>
            <p>
                <label>Confirmar Senha</label>
                <input type="password" name="confirmar_senha" required placeholder="******">
            </p>
            <button type="submit">Registrar</button>
        </form>
        <a href="index.php">Voltar ao Login</a>
    </div>
</body>
</html>