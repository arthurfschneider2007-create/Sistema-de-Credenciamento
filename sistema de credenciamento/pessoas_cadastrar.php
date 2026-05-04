<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }

// 1. Busca as empresas e cargos para os selects
$sql_empresas = "SELECT ID, NOME_FANTASIA FROM empresas WHERE EXCLUIDO_EM IS NULL";
$query_empresas = $mysqli->query($sql_empresas);

$sql_cargos = "SELECT ID, NOME FROM cargos ORDER BY NOME ASC";
$query_cargos = $mysqli->query($sql_cargos);

if(isset($_POST['nome'])) {
    
    $nome = $mysqli->real_escape_string(trim(strip_tags($_POST['nome'])));
    $empresa_id = $_POST['empresa_id'];
    $cpf = $mysqli->real_escape_string(trim(strip_tags($_POST['cpf'])));
    $ingresso = $_POST['ingresso_permanente']; 
    $cargo_id = empty($_POST['cargo_id']) ? "NULL" : "'" . $_POST['cargo_id'] . "'";

    // --- LÓGICA DO UPLOAD DE IMAGEM ---
    $caminho_imagem = ""; 
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $novo_nome = md5(time()) . "." . $extensao; // Gera nome único
        $diretorio = "uploads/"; // Certifique-se que esta pasta existe

        // Cria a pasta se não existir
        if(!is_dir($diretorio)) mkdir($diretorio, 0777, true);

        if(move_uploaded_file($_FILES['foto']['tmp_name'], $diretorio . $novo_nome)) {
            $caminho_imagem = $diretorio . $novo_nome;
        }
    }

    // 2. INSERT atualizado com a coluna FOTO (verifique se ela existe no seu banco)
    $sql_code = "INSERT INTO pessoas (EMPRESA_ID, CARGO_ID, NOME, CPF, INGRESSO_PERMANENTE, FOTO) 
                 VALUES ('$empresa_id', $cargo_id, '$nome', '$cpf', '$ingresso', '$caminho_imagem')";
    
    if($mysqli->query($sql_code)) {
        header("Location: pessoas_lista.php");
    } else {
        echo "Erro ao cadastrar: " . $mysqli->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Pessoa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; display: flex; flex-direction: column; min-height: 100vh; }
        header { background: #333; color: white; padding: 15px; text-align: center; }
        .container { display: flex; flex: 1; }
        nav { width: 200px; background: #f4f4f4; padding: 20px; border-right: 1px solid #ddd; }
        main { flex: 1; padding: 20px; background: white; display: flex; justify-content: center; align-items: center; }
        form { width: 100%; max-width: 400px; background: #f9f9f9; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        p { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #4CAF50; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; margin-top: 10px; }
        button:hover { background: #45a049; }
        .btn-cancelar { display: block; text-align: center; margin-top: 15px; color: #007BFF; text-decoration: none; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 15px; }
        nav a { text-decoration: none; color: #333; font-weight: bold; }
    </style>
</head>
<body>
    <header><h1>Sistema de Credenciamento - 2026</h1></header>
    <div class="container">
        <nav>
            <ul>
                <li><a href="painel.php">Home</a></li>
                <li><a href="empresas_lista.php">Empresas</a></li>
                <li><a href="pessoas_lista.php"><b>Pessoas</b></a></li>
                <li><a href="cargos_lista.php">Cargos</a></li>
                <li><a href="tipos_lista.php">Tipos</a></li>
                <li><a href="logout.php">Sair</a></li>
            </ul>
        </nav>
        <main>
            <!-- IMPORTANTE: Adicionado enctype para permitir envio de arquivos -->
            <form action="" method="POST" enctype="multipart/form-data">
                <h2>Nova Pessoa</h2>
                
                <p>
                    <label>Foto de Perfil:</label>
                    <input type="file" name="foto" accept="image/*">
                </p>

                <p>
                    <label>Nome:</label>
                    <input type="text" name="nome" required autofocus>
                </p>
                <p>
                    <label>Empresa:</label>
                    <select name="empresa_id" required>
                        <option value="">Selecione...</option>
                        <?php while($emp = $query_empresas->fetch_assoc()) { ?>
                            <option value="<?php echo $emp['ID']; ?>"><?php echo $emp['NOME_FANTASIA']; ?></option>
                        <?php } ?>
                    </select>
                </p>
                <p>
                    <label>Cargo (Opcional):</label>
                    <select name="cargo_id">
                        <option value="">Nenhum</option>
                        <?php while($cargo = $query_cargos->fetch_assoc()) { ?>
                            <option value="<?php echo $cargo['ID']; ?>"><?php echo $cargo['NOME']; ?></option>
                        <?php } ?>
                    </select>
                </p>
                <p>
                    <label>CPF (apenas números):</label>
                    <input type="text" name="cpf" maxlength="11">
                </p>
                <p>
                    <label>Ingresso Permanente?</label>
                    <select name="ingresso_permanente">
                        <option value="N">Não (N)</option>
                        <option value="S">Sim (S)</option>
                    </select>
                </p>
                <button type="submit">Salvar Pessoa</button>
                <a href="pessoas_lista.php" class="btn-cancelar">Cancelar</a>
            </form>
        </main>
    </div>
</body>
</html>
