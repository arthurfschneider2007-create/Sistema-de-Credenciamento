<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }

$id = intval($_GET['id']);

if(isset($_POST['nome'])) {
    $nome = $mysqli->real_escape_string(trim(strip_tags($_POST['nome'])));
    $empresa_id = $_POST['empresa_id'];
    $cpf = $mysqli->real_escape_string(trim(strip_tags($_POST['cpf'])));
    $ingresso = $_POST['ingresso_permanente'];

    $sql_code = "UPDATE pessoas SET 
                    EMPRESA_ID = '$empresa_id', 
                    NOME = '$nome', 
                    CPF = '$cpf', 
                    INGRESSO_PERMANENTE = '$ingresso',
                    ATUALIZADO_EM = NOW() 
                 WHERE ID = '$id'";
    
    if($mysqli->query($sql_code)) {
        header("Location: pessoas_lista.php");
        exit();
    }
}

$query_pessoa = $mysqli->query("SELECT * FROM pessoas WHERE ID = '$id'");
$pessoa = $query_pessoa->fetch_assoc();

$query_empresas = $mysqli->query("SELECT ID, NOME_FANTASIA FROM empresas WHERE EXCLUIDO_EM IS NULL");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Pessoa</title>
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
                <li><a href="empresas_lista.php">Empresas</a></li>
                <li><a href="pessoas_lista.php"><b>Pessoas</b></a></li>
                <li><a href="cargos_lista.php">Cargos</a></li>
                <li><a href="tipos_lista.php">Tipos</a></li>
                <li><a href="logout.php" class="btn-sair">Sair</a></li>
            </ul>
        </nav>
        <main>
            <form action="" method="POST">
                <h2>Editar Pessoa</h2>
                <p>
                    <label>Nome:</label>
                    <input type="text" name="nome" value="<?php echo $pessoa['NOME']; ?>" required>
                </p>
                <p>
                    <label>Empresa:</label>
                    <select name="empresa_id" required>
                        <?php while($emp = $query_empresas->fetch_assoc()) { ?>
                            <option value="<?php echo $emp['ID']; ?>" <?php if($emp['ID'] == $pessoa['EMPRESA_ID']) echo "selected"; ?>>
                                <?php echo $emp['NOME_FANTASIA']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </p>
                <p>
                    <label>CPF:</label>
                    <input type="text" name="cpf" value="<?php echo $pessoa['CPF']; ?>" maxlength="11">
                </p>
                <p>
                    <label>Ingresso Permanente?</label>
                    <select name="ingresso_permanente">
                        <option value="N" <?php if($pessoa['INGRESSO_PERMANENTE'] == 'N') echo "selected"; ?>>Não (N)</option>
                        <option value="S" <?php if($pessoa['INGRESSO_PERMANENTE'] == 'S') echo "selected"; ?>>Sim (S)</option>
                    </select>
                </p>
                <button type="submit">Salvar Alterações</button>
                <a href="pessoas_lista.php">Cancelar</a>
            </form>
        </main>
    </div>
</body>
</html>
