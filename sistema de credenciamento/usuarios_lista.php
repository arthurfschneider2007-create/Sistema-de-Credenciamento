<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }
if(!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }

// Pega o ID da empresa e garante que é um número
$empresa_id = isset($_GET['empresa_id']) ? intval($_GET['empresa_id']) : 0;

// Busca o nome da empresa
$sql_empresa = $mysqli->query("SELECT NOME_FANTASIA FROM empresas WHERE ID = '$empresa_id'");
$dados_empresa = $sql_empresa->fetch_assoc();

// TRAVA DE SEGURANÇA: Se a empresa não existir no banco, volta para a lista de empresas
if(!$dados_empresa) {
    header("Location: empresas_lista.php");
    exit();
}

// Lógica de Busca interna na lista de usuários
$busca = isset($_GET['busca']) ? $mysqli->real_escape_string($_GET['busca']) : "";

// Busca usuários vinculados a esta empresa específica
$sql_usuarios = "SELECT * FROM usuarios 
                 WHERE EMPRESA_ID = '$empresa_id' 
                 AND (NOME LIKE '%$busca%' OR EMAIL LIKE '%$busca%')
                 ORDER BY NOME ASC";
$query_usuarios = $mysqli->query($sql_usuarios) or die($mysqli->error);
$total = $query_usuarios->num_rows;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Usuários - <?php echo $dados_empresa['NOME_FANTASIA']; ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; display: flex; flex-direction: column; min-height: 100vh; }
        header { background: #333; color: white; padding: 15px; text-align: center; }
        .container { display: flex; flex: 1; }
        nav { width: 200px; background: #f4f4f4; padding: 20px; border-right: 1px solid #ddd; }
        main { flex: 1; padding: 20px; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 15px; }
        nav a { text-decoration: none; color: #333; font-weight: bold; }
        nav a:hover { color: blue; }
        .active { color: blue; text-decoration: underline; }
        .btn-sair { color: red; margin-top: 30px; display: block; }

        /* Estilo da Pesquisa */
        .busca-box { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; background: #f9f9f9; padding: 15px; border-radius: 5px; border: 1px solid #ddd; }
        .busca-box input { padding: 8px; width: 250px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-lupa { padding: 8px 15px; background: #333; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn-limpar { padding: 8px 15px; background: #ccc; color: #333; border: none; border-radius: 4px; text-decoration: none; font-size: 14px; }
        .qtd-registros { margin-left: auto; font-weight: bold; color: #666; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #eee; }
        .btn-novo { background: #0d6efd; color: white; padding: 10px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 10px; }
        
        td a { color: blue; font-weight: normal; }
        td a.btn-excluir { color: red; }
        .btn-voltar { display: inline-block; margin-top: 20px; color: #666; text-decoration: none; font-weight: bold; }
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
            <h2>Empresa: <span style="color: #0d6efd;"><?php echo $dados_empresa['NOME_FANTASIA']; ?></span></h2>
            
            <a href="usuarios_cadastrar.php?empresa_id=<?php echo $empresa_id; ?>" class="btn-novo">+ Novo Usuário</a>

            <form action="" method="GET" class="busca-box">
                <!-- Importante manter o id da empresa na busca -->
                <input type="hidden" name="empresa_id" value="<?php echo $empresa_id; ?>">
                <input type="text" name="busca" placeholder="Pesquisar por nome ou e-mail..." value="<?php echo $busca; ?>">
                <button type="submit" class="btn-lupa">🔍</button>
                <a href="usuarios_lista.php?empresa_id=<?php echo $empresa_id; ?>" class="btn-limpar">Limpar</a>
                <div class="qtd-registros">Total: <?php echo $total; ?> registros</div>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th width="150">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($total > 0) { 
                        while($user = $query_usuarios->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $user['ID']; ?></td>
                            <td><?php echo $user['NOME']; ?></td>
                            <td><?php echo $user['EMAIL']; ?></td>
                            <td>
                                <a href="usuarios_editar.php?id=<?php echo $user['ID']; ?>">Editar</a> | 
                                <a href="usuarios_excluir.php?id=<?php echo $user['ID']; ?>" class="btn-excluir" onclick="return confirm('Tem certeza?')">Excluir</a>
                            </td>
                        </tr>
                        <?php } 
                    } else { ?>
                        <tr>
                            <td colspan="4" style="text-align:center;">Nenhum usuário vinculado.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            
            <a href="empresas_lista.php" class="btn-voltar">← Voltar para Empresas</a>
        </main>
    </div>
</body>
</html>
