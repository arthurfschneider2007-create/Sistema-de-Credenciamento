<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }

if(isset($_POST['nome_fantasia'])) {
    $nome = $mysqli->real_escape_string(trim(strip_tags($_POST['nome_fantasia'])));
    $razao = $mysqli->real_escape_string(trim(strip_tags($_POST['razao_social'])));
    $cnpj = $mysqli->real_escape_string(trim(strip_tags($_POST['cnpj'])));

    $sql_code = "INSERT INTO empresas (nome_fantasia, razao_social, cnpj) VALUES ('$nome', '$razao', '$cnpj')";
    
    if($mysqli->query($sql_code)) {
        header("Location: empresas_lista.php");
    } else {
        echo "Erro ao cadastrar: " . $mysqli->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Empresa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; display: flex; flex-direction: column; height: 100vh; }
        header { background: #333; color: white; padding: 15px; text-align: center; }
        .container { display: flex; flex: 1; }
        nav { width: 200px; background: #f4f4f4; padding: 20px; border-right: 1px solid #ddd; }
        main { flex: 1; padding: 20px; background: white; display: flex; justify-content: center; align-items: center; }
        form { width: 100%; max-width: 400px; background: #f9f9f9; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        p { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; }
        button { width: 100%; padding: 10px; background: #4CAF50; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        button:hover { background: #45a049; }
        a { display: inline-block; margin-top: 10px; color: #007BFF; text-decoration: none; }
        a:hover { text-decoration: underline; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 15px; }
        nav a { text-decoration: none; color: #333; font-weight: bold; }
        nav a:hover { color: blue; }
        .btn-sair { color: red; }
    </style>
</head>
<body>
    <header>
        <h1>Sistema de Credenciamento - 2026</h1>
    </header>
    <div class="container">
        <nav>
            <ul>
                <li><a href="painel.php">Home</a></li>
                <li><a href="empresas_lista.php"><b>Empresas</b></a></li>
                <li><a href="pessoas_lista.php">Pessoas</a></li>
                <li><a href="cargos_lista.php">Cargos</a></li>
                <li><a href="tipos_lista.php">Tipos</a></li>
                <li><a href="logout.php" class="btn-sair">Sair</a></li>
            </ul>
        </nav>
        <main>
            <form action="" method="POST">
                <h2>Nova Empresa</h2>
                <p>
                    <label>Nome Fantasia:</label>
                    <input type="text" name="nome_fantasia" required autofocus>
                </p>
                <p>
                    <label>Razão Social:</label>
                    <input type="text" name="razao_social" required>
                </p>
                <p>
                    <label>CNPJ:</label>
                    <input type="text" name="cnpj" maxlength="14">
                </p>
                <button type="submit">Salvar Empresa</button>
                <a href="empresas_lista.php">Cancelar</a>
            </form>
        </main>
    </div>
</body>
</html>
