<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }
if(!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }

if(isset($_POST['nome'])) {
    
    $nome = $mysqli->real_escape_string(trim(strip_tags($_POST['nome'])));
    $controla_espacos = $_POST['controla_espacos']; 

    if(!empty($nome)) {
        $sql_code = "INSERT INTO tipos (NOME, CONTROLA_ESPACOS) VALUES ('$nome', '$controla_espacos')";
        
        if($mysqli->query($sql_code)) {
            header("Location: tipos_lista.php");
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
    <title>Cadastrar Tipo - Sistema</title>
    <style>
        /* Estilo padrão do seu sistema */
        body { font-family: Arial, sans-serif; margin: 0; display: flex; flex-direction: column; min-height: 100vh; }
        header { background: #333; color: white; padding: 15px; text-align: center; }
        .container { display: flex; flex: 1; }
        nav { width: 200px; background: #f4f4f4; padding: 20px; border-right: 1px solid #ddd; }
        main { flex: 1; padding: 20px; display: flex; justify-content: center; align-items: center; background: #fff; }
        
        /* Estilo do Menu Lateral */
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 15px; }
        nav a { text-decoration: none; color: #333; font-weight: bold; }
        nav a:hover { color: blue; }
        .active { color: blue; text-decoration: underline; }
        .btn-sair { color: red; margin-top: 30px; display: block; }

        /* Estilo do Formulário (Bonito e Centralizado) */
        form { width: 100%; max-width: 400px; background: #f9f9f9; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border: 1px solid #ddd; }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, select { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 5px; font-size: 16px; box-sizing: border-box; }
        
        /* Botões */
        button { width: 100%; padding: 12px; background: #4CAF50; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; transition: 0.3s; }
        button:hover { background: #45a049; }
        .btn-cancelar { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; font-size: 14px; }
        .btn-cancelar:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <header><h1>Sistema de Credenciamento - 2026</h1></header>
    <div class="container">
        <nav>
            <ul>
                <li><a href="painel.php">Home</a></li>
                <li><a href="empresas_lista.php">Empresas</a></li>
                <li><a href="pessoas_lista.php">Pessoas</a></li>
                <li><a href="cargos_lista.php">Cargos</a></li>
                <li><a href="tipos_lista.php" class="active">Tipos</a></li>
                <li><a href="logout.php" class="btn-sair">Sair</a></li>
            </ul>
        </nav>
        <main>
            <form action="" method="POST">
                <h2>Novo Tipo de Acesso</h2>
                
                <label>Nome do Tipo:</label>
                <input type="text" name="nome" placeholder="Ex: Visitante, Staff, VIP..." required autofocus>

                <label>Controla Espaços?</label>
                <select name="controla_espacos">
                    <option value="S">Sim (S)</option>
                    <option value="N">Não (N)</option>
                </select>

                <button type="submit">Salvar Tipo</button>
                <a href="tipos_lista.php" class="btn-cancelar">Voltar para a lista</a>
            </form>
        </main>
    </div>
</body>
</html>
