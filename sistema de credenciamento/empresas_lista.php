<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }
if(!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }

// Lógica de Busca
$busca = isset($_GET['busca']) ? $mysqli->real_escape_string($_GET['busca']) : "";

// SQL com Filtro (Busca por Nome Fantasia ou CNPJ)
$sql_code = "SELECT * FROM empresas 
             WHERE excluido_em IS NULL 
             AND (NOME_FANTASIA LIKE '%$busca%' OR CNPJ LIKE '%$busca%')
             ORDER BY NOME_FANTASIA ASC";
$sql_query = $mysqli->query($sql_code) or die($mysqli->error);
$total = $sql_query->num_rows;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Empresas - Sistema</title>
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
        .active { color: blue; text-decoration: underline; }
        .btn-sair { color: red; margin-top: 30px; display: block; }

        /* Estilo da Pesquisa */
        .busca-box { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; background: #f9f9f9; padding: 15px; border-radius: 5px; border: 1px solid #ddd; }
        .busca-box input { padding: 8px; width: 250px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-lupa { padding: 8px 15px; background: #333; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn-limpar { padding: 8px 15px; background: #ccc; color: #333; border: none; border-radius: 4px; text-decoration: none; font-size: 14px; }
        .qtd-registros { margin-left: auto; font-weight: bold; color: #666; }

        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #eee; }
        .btn-novo { background: green; color: white; padding: 10px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 10px; }
        
        /* Estilo dos Botões de Ação na Tabela */
        .btn-acao { color: white !important; padding: 5px 10px; border-radius: 3px; text-decoration: none; font-size: 13px; font-weight: normal !important; display: inline-block; margin-right: 3px; }
        .btn-verde { background: #198754; }
        .btn-amarelo { background: #ffc107; color: #212529 !important; } /* Botão Alterar */
        .btn-vermelho { background: #dc3545; }
        .btn-azul { background: #0d6efd; }
    </style>
</head>
<body>
    <header><h1>Sistema de Credenciamento - 2026</h1></header>
    <div class="container">
        <nav>
            <ul>
                <li><a href="painel.php">Home</a></li>
                <li><a href="empresas_lista.php" class="active">Empresas</a></li>
                <li><a href="pessoas_lista.php">Pessoas</a></li>
                <li><a href="cargos_lista.php">Cargos</a></li>
                <li><a href="tipos_lista.php">Tipos</a></li>
                <li><a href="usuarios_lista.php">Usuários</a></li>
                <li><a href="logout.php" class="btn-sair">Sair</a></li>
            </ul>
        </nav>
        <main>
            <h2>Empresas Cadastradas</h2>
            <a href="empresas_cadastrar.php" class="btn-novo"> + Novo Cadastro</a>

            <form action="" method="GET" class="busca-box">
                <input type="text" name="busca" placeholder="Nome ou CNPJ..." value="<?php echo $busca; ?>">
                <button type="submit" class="btn-lupa">🔍</button>
                <a href="empresas_lista.php" class="btn-limpar">Limpar</a>
                <div class="qtd-registros">Total: <?php echo $total; ?> registros</div>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome Fantasia</th>
                        <th width="350">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($empresa = $sql_query->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $empresa['ID']; ?></td>
                        <td><?php echo $empresa['NOME_FANTASIA']; ?></td>
                        <td>
                            <!-- Botão Alterar adicionado aqui -->
                            <a href="empresas_editar.php?id=<?php echo $empresa['ID']; ?>" class="btn-acao btn-amarelo">Alterar</a>

                            <a href="pessoas_lista.php?empresa_id=<?php echo $empresa['ID']; ?>" class="btn-acao btn-verde">Pessoas</a> 
                            
                            <a href="empresas_excluir.php?id=<?php echo $empresa['ID']; ?>" 
                               class="btn-acao btn-vermelho" 
                               onclick="return confirm('Tem certeza?')">Excluir</a>
                            
                            <a href="usuarios_lista.php?empresa_id=<?php echo $empresa['ID']; ?>" class="btn-acao btn-azul">Usuários</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
