<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }
if(!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }

$id = intval($_GET['id']);

// Se o formulário for enviado, atualiza os dados
if(isset($_POST['nome'])) {
    $nome = $mysqli->real_escape_string(trim(strip_tags($_POST['nome'])));
    $controla_espacos = $_POST['controla_espacos']; 

    if(!empty($nome)) {
        $sql_code = "UPDATE tipos SET NOME = '$nome', CONTROLA_ESPACOS = '$controla_espacos' WHERE ID = '$id'";
        if($mysqli->query($sql_code)) {
            header("Location: tipos_lista.php");
            exit();
        } else {
            echo "Erro ao atualizar: " . $mysqli->error;
        }
    }
}

// Busca os dados atuais para preencher o formulário
$sql_query = $mysqli->query("SELECT * FROM tipos WHERE ID = '$id'") or die($mysqli->error);
$tipo = $sql_query->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Tipo - Sistema</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; display: flex; flex-direction: column; min-height: 100vh; }
        header { background: #333; color: white; padding: 15px; text-align: center; }
        .container { display: flex; flex: 1; }
        nav { width: 200px; background: #f4f4f4; padding: 20px; border-right: 1px solid #ddd; }
        main { flex: 1; padding: 20px; display: flex; justify-content: center; align-items: center; background: #fff; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 15px; }
        nav a { text-decoration: none; color: #333; font-weight: bold; }
        nav a:hover { color: blue; }
        .active { color: blue; text-decoration: underline; }
        .btn-sair { color: red; margin-top: 30px; display: block; }
        form { width: 100%; max-width: 400px; background: #f9f9f9; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border: 1px solid #ddd; }
        h2 { text-align: center; margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 5px; font-size: 16px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #007BFF; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .btn-cancelar { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; }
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
                <h2>Editar Tipo</h2>
                <label>Nome do Tipo:</label>
                <input type="text" name="nome" value="<?php echo $tipo['NOME']; ?>" required>

                <label>Controla Espaços?</label>
                <select name="controla_espacos">
                    <option value="S" <?php if($tipo['CONTROLA_ESPACOS'] == 'S') echo 'selected'; ?>>Sim (S)</option>
                    <option value="N" <?php if($tipo['CONTROLA_ESPACOS'] == 'N') echo 'selected'; ?>>Não (N)</option>
                </select>

                <button type="submit">Atualizar Tipo</button>
                <a href="tipos_lista.php" class="btn-cancelar">Cancelar</a>
            </form>
        </main>
    </div>
</body>
</html>
