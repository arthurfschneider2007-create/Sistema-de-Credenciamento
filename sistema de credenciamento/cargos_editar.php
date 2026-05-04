<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }
if(!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }

$id = intval($_GET['id']);

// Busca os dados atuais do cargo
$sql_query = $mysqli->query("SELECT * FROM cargos WHERE ID = '$id'") or die($mysqli->error);
$cargo = $sql_query->fetch_assoc();

if(!$cargo) {
    echo "Cargo não encontrado.";
    exit();
}

// Lógica de atualização
if(isset($_POST['nome'])) {
    $nome = $mysqli->real_escape_string($_POST['nome']);
    
    $mysqli->query("UPDATE cargos SET NOME = '$nome' WHERE ID = '$id'") or die($mysqli->error);
    header("Location: cargos_lista.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Cargo - Sistema</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; display: flex; flex-direction: column; min-height: 100vh; }
        header { background: #333; color: white; padding: 15px; text-align: center; }
        .container { display: flex; flex: 1; }
        nav { width: 200px; background: #f4f4f4; padding: 20px; border-right: 1px solid #ddd; }
        main { flex: 1; padding: 20px; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 15px; }
        a { text-decoration: none; color: #333; font-weight: bold; }
        a:hover { color: blue; }
        .active { color: blue; }
        .btn-sair { color: red; margin-top: 30px; display: block; }
        
        /* Estilos do Formulário */
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"] { width: 100%; max-width: 400px; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-salvar { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-salvar:hover { background: #0056b3; }
        .btn-cancelar { background: #6c757d; color: white; padding: 10px 20px; border: none; border-radius: 5px; text-decoration: none; font-size: 13.5px; margin-left: 10px; }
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
                <li><a href="cargos_lista.php" class="active">Cargos</a></li>
                <li><a href="tipos_lista.php">Tipos</a></li>
                <li><a href="logout.php" class="btn-sair">Sair</a></li>
            </ul>
        </nav>
        <main>
            <h2>Editar Cargo</h2>
            
            <form action="" method="POST">
                <div class="form-group">
                    <label>Nome do Cargo</label>
                    <input type="text" name="nome" value="<?php echo $cargo['NOME']; ?>" required autofocus>
                </div>
                
                <button type="submit" class="btn-salvar">Salvar Alterações</button>
                <a href="cargos_lista.php" class="btn-cancelar">Cancelar</a>
            </form>
        </main>
    </div>
</body>
</html>
