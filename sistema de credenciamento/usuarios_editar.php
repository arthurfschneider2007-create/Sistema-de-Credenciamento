<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }
if(!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }

$id = intval($_GET['id']);

if(isset($_POST['nome'])) {
    $nome = $mysqli->real_escape_string($_POST['nome']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $empresa_id = intval($_POST['empresa_id']);
    
    $sql_senha = "";
    if(!empty($_POST['senha'])) {
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
        $sql_senha = ", SENHA = '$senha'";
    }

    $sql_code = "UPDATE usuarios SET NOME = '$nome', EMAIL = '$email' $sql_senha WHERE ID = '$id'";
    
    if($mysqli->query($sql_code)) {
        header("Location: usuarios_lista.php?empresa_id=" . $empresa_id);
        exit();
    }
}

$sql_query = $mysqli->query("SELECT * FROM usuarios WHERE ID = '$id'");
$usuario = $sql_query->fetch_assoc();

// Trava de segurança caso o usuário não exista
if(!$usuario) {
    header("Location: empresas_lista.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário - Sistema</title>
    <style>
        /* Estilo padronizado com as outras páginas */
        body { font-family: Arial, sans-serif; margin: 0; display: flex; flex-direction: column; min-height: 100vh; }
        header { background: #333; color: white; padding: 15px; text-align: center; }
        .container { display: flex; flex: 1; }
        nav { width: 200px; background: #f4f4f4; padding: 20px; border-right: 1px solid #ddd; }
        main { flex: 1; padding: 20px; display: flex; justify-content: center; align-items: center; background: #fff; }
        
        /* Menu Lateral Padronizado */
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 15px; }
        nav a { text-decoration: none; color: #333; font-weight: bold; }
        nav a:hover { color: blue; }
        .btn-sair { color: red; margin-top: 30px; display: block; }

        /* Formulário de Edição */
        form { width: 100%; max-width: 400px; background: #f9f9f9; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border: 1px solid #ddd; }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-size: 16px; }
        
        /* Botão Alterar (Amarelo/Ambar conforme empresas_lista) */
        button { width: 100%; padding: 12px; background: #ffc107; color: #212529; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background: #e0a800; }
        
        .btn-cancelar { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; }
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
                <li><a href="tipos_lista.php">Tipos</a></li>
                <li><a href="logout.php" class="btn-sair">Sair</a></li>
            </ul>
        </nav>
        <main>
            <form action="" method="POST">
                <h2>Editar Usuário</h2>
                
                <input type="hidden" name="empresa_id" value="<?php echo $usuario['EMPRESA_ID']; ?>">
                
                <label>Nome Completo:</label>
                <input type="text" name="nome" value="<?php echo $usuario['NOME']; ?>" required>

                <label>E-mail:</label>
                <input type="email" name="email" value="<?php echo $usuario['EMAIL']; ?>" required>

                <label>Nova Senha:</label>
                <input type="password" name="senha" placeholder="Deixe em branco para não alterar">

                <button type="submit">Salvar Alterações</button>
                <a href="usuarios_lista.php?empresa_id=<?php echo $usuario['EMPRESA_ID']; ?>" class="btn-cancelar">Cancelar e Voltar</a>
            </form>
        </main>
    </div>
</body>
</html>
