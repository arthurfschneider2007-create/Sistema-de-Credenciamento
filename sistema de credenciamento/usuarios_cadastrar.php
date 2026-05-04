<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }
if(!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }

// Pega o ID da empresa que veio da URL (do botão azul da lista de empresas)
$empresa_id_url = isset($_GET['empresa_id']) ? intval($_GET['empresa_id']) : 0;

// Busca o nome da empresa para exibir no formulário
$sql_empresa = $mysqli->query("SELECT NOME_FANTASIA FROM empresas WHERE ID = '$empresa_id_url'");
$dados_empresa = $sql_empresa->fetch_assoc();

// TRAVA DE SEGURANÇA: Se a empresa não existir, volta para a lista geral
if(!$dados_empresa) {
    header("Location: empresas_lista.php");
    exit();
}

if(isset($_POST['nome'])) {
    
    $nome = $mysqli->real_escape_string($_POST['nome']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); // Senha segura
    
    // REGRAS DA SUA ESPECIFICAÇÃO:
    $categoria_id = 3; // Sempre 3 para usuários inseridos via empresa (Expositor)
    $empresa_id = $empresa_id_url; 

    $sql_code = "INSERT INTO usuarios (NOME, EMAIL, SENHA, CATEGORIA_ID, EMPRESA_ID) 
                 VALUES ('$nome', '$email', '$senha', '$categoria_id', '$empresa_id')";
    
    if($mysqli->query($sql_code)) {
        header("Location: usuarios_lista.php?empresa_id=" . $empresa_id);
        exit();
    } else {
        echo "Erro ao cadastrar: " . $mysqli->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Vincular Usuário - Sistema</title>
    <style>
        /* Estilo padronizado com as suas outras páginas */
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

        /* Formulário */
        form { width: 100%; max-width: 400px; background: #f9f9f9; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border: 1px solid #ddd; }
        h2 { text-align: center; margin-bottom: 10px; color: #333; }
        .info-vinc { text-align: center; margin-bottom: 20px; font-size: 14px; color: #666; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-size: 16px; }
        
        button { width: 100%; padding: 12px; background: #0d6efd; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background: #0b5ed7; }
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
                <h2>Vincular Usuário</h2>
                <div class="info-vinc">
                    Empresa: <strong><?php echo $dados_empresa['NOME_FANTASIA']; ?></strong><br>
                    Perfil: <span style="color: blue;">Categoria 3 (Expositor)</span>
                </div>
                <hr style="border: 0; border-top: 1px solid #eee; margin-bottom: 20px;">

                <label>Nome Completo:</label>
                <input type="text" name="nome" placeholder="Ex: João Silva" required autofocus>

                <label>E-mail (Login):</label>
                <input type="email" name="email" placeholder="usuario@email.com" required>

                <label>Senha de Acesso:</label>
                <input type="password" name="senha" placeholder="Mínimo 6 caracteres" required>

                <button type="submit">Salvar Usuário</button>
                <a href="usuarios_lista.php?empresa_id=<?php echo $empresa_id_url; ?>" class="btn-cancelar">Cancelar e Voltar</a>
            </form>
        </main>
    </div>
</body>
</html>
