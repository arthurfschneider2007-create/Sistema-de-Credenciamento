<?php
if(!isset($_SESSION)) { session_start(); }

include('conexao.php');

if(isset($_POST['email']) && isset($_POST['senha'])) {
    
    $email = $mysqli->real_escape_string(trim(strip_tags($_POST['email'])));
    $senha_digitada = $_POST['senha'];
    $senha_cripto = md5($senha_digitada); 

    $sql_code = "SELECT * FROM usuarios WHERE email = '$email' AND senha = '$senha_cripto'";
    $sql_query = $mysqli->query($sql_code) or die("Erro no SQL: " . $mysqli->error);

    if($sql_query->num_rows == 1) {
        $usuario = $sql_query->fetch_assoc();

        $_SESSION['id'] = $usuario['ID'];
        $_SESSION['nome'] = $usuario['NOME'];

        header("Location: painel.php");
        exit(); 
    } else {
        $erro = "E-mail ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #020410 0%, #f3f2f5 100%);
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
            background: #5500ff4f;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #5200cc5d;
        }
    </style>
</head>
<body>
    <div class="login-panel">
        <h1>Login</h1>

        <?php if(isset($erro)) echo "<p class='error'>$erro</p>"; ?>

        <form action="" method="POST">
            <p>
                <label>Usuário</label>
                <input type="email" name="email" autofocus required placeholder="seu@email.com"> 
            </p>
            <p>
                <label>Senha</label>
                <input type="password" name="senha" required placeholder="******">
            </p>
            <p>
                <button type="submit">Login</button>
            </p>
            <p>
                <a href="registro.php" style="color: white; text-decoration: none;">Criar Conta</a>
            </p>
        </form>
    </div>
</body>
</html>
