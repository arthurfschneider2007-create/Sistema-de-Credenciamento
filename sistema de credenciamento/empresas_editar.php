<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }
if(!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }

$id = intval($_GET['id']); 

// 1. Busca os tipos disponíveis para o select (para aparecer na lista)
$sql_tipos = "SELECT * FROM tipos ORDER BY NOME ASC";
$query_tipos = $mysqli->query($sql_tipos);

// 2. Lógica para salvar as alterações
if(isset($_POST['nome_fantasia'])) {
    $nome = $mysqli->real_escape_string(trim(strip_tags($_POST['nome_fantasia'])));
    $razao = $mysqli->real_escape_string(trim(strip_tags($_POST['razao_social'])));
    $cnpj = $mysqli->real_escape_string(trim(strip_tags($_POST['cnpj'])));
    $tipo_id = $_POST['tipo_id'];
    $controla_espacos = $_POST['controla_espacos'];

    $sql_code = "UPDATE empresas SET 
                NOME_FANTASIA = '$nome', 
                RAZAO_SOCIAL = '$razao', 
                CNPJ = '$cnpj', 
                TIPO_ID = '$tipo_id',
                CONTROLA_ESPACOS = '$controla_espacos',
                ATUALIZADO_EM = NOW() 
                WHERE ID = '$id'";
    
    if($mysqli->query($sql_code)) {
        header("Location: empresas_lista.php");
        exit();
    }
}

// 3. Busca os dados atuais dessa empresa específica para preencher o formulário
$sql_query = $mysqli->query("SELECT * FROM empresas WHERE ID = '$id'");
$empresa = $sql_query->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Empresa - Sistema</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; display: flex; flex-direction: column; min-height: 100vh; }
        header { background: #333; color: white; padding: 15px; text-align: center; }
        .container { display: flex; flex: 1; }
        nav { width: 200px; background: #f4f4f4; padding: 20px; border-right: 1px solid #ddd; }
        main { flex: 1; padding: 20px; background: white; display: flex; justify-content: center; align-items: center; }
        form { width: 100%; max-width: 450px; background: #f9f9f9; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border: 1px solid #ddd; }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        p { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #4CAF50; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        button:hover { background: #45a049; }
        .btn-voltar { display: block; text-align: center; margin-top: 15px; color: #007BFF; text-decoration: none; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 15px; }
        nav a { text-decoration: none; color: #333; font-weight: bold; }
        .btn-sair { color: red; }
    </style>
</head>
<body>
    <header><h1>Sistema de Credenciamento - 2026</h1></header>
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
                <h2>Editar Empresa</h2>
                <p>
                    <label>Nome Fantasia:</label>
                    <input type="text" name="nome_fantasia" value="<?php echo $empresa['NOME_FANTASIA']; ?>" required>
                </p>
                <p>
                    <label>Razão Social:</label>
                    <input type="text" name="razao_social" value="<?php echo $empresa['RAZAO_SOCIAL']; ?>" required>
                </p>
                <p>
                    <label>CNPJ:</label>
                    <input type="text" name="cnpj" value="<?php echo $empresa['CNPJ']; ?>" maxlength="14">
                </p>

                <p>
                    <label>Tipo de Empresa:</label>
                    <select name="tipo_id" required>
                        <option value="">Selecione...</option>
                        <?php while($tipo = $query_tipos->fetch_assoc()) { ?>
                            <option value="<?php echo $tipo['ID']; ?>" <?php if($empresa['TIPO_ID'] == $tipo['ID']) echo 'selected'; ?>>
                                <?php echo $tipo['NOME']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </p>

                <p>
                    <label>Controla Espaços?</label>
                    <select name="controla_espacos">
                        <?php $valor_atual = $empresa['CONTROLA_ESPACOS'] ?? 'N'; ?>
                        <option value="S" <?php if($valor_atual == 'S') echo 'selected'; ?>>Sim (S)</option>
                        <option value="N" <?php if($valor_atual == 'N') echo 'selected'; ?>>Não (N)</option>
                    </select>
                </p>

                <button type="submit">Salvar Alterações</button>
                <a href="empresas_lista.php" class="btn-voltar">Cancelar</a>
            </form>
        </main>
    </div>
</body>
</html>
