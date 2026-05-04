<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }
if(!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }

if(isset($_POST['nome'])) {
    
    // Protege contra SQL Injection e limpa tags HTML
    $nome = $mysqli->real_escape_string(trim(strip_tags($_POST['nome'])));

    if(empty($nome)) {
        echo "Preencha o nome do cargo.";
    } else {
        // Insere o novo cargo
        $sql_code = "INSERT INTO cargos (NOME) VALUES ('$nome')";
        
        if($mysqli->query($sql_code)) {
            header("Location: cargos_lista.php");
            exit();
        } else {
            echo "Erro ao cadastrar: " . $mysqli->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Cargo</title>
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
        .active { color: blue; text-decoration: underline; }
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
                <li><a href="empresas_lista.php">Empresas</a></li>
                <li><a href="pessoas_lista.php">Pessoas</a></li>
                <li><a href="cargos_lista.php" class="active"><b>Cargos</b></a></li>
                <li><a href="tipos_lista.php">Tipos</a></li>
                <li><a href="logout.php" class="btn-sair">Sair</a></li>
            </ul>
        </nav>
        <main>
            <form action="" method="POST">
                <h2>Novo Cargo</h2>
                <p>
                    <label>Nome do Cargo:</label>
                    <input type="text" name="nome" placeholder="Ex: Gerente, Vendedor..." required autofocus>
                </p>
                <button type="submit">Salvar Cargo</button>
                <a href="cargos_lista.php">Cancelar</a>
            </form>
        </main>
    </div>
</body>
</html>
