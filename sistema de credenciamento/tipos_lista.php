<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }
if(!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }

// Lógica de Busca
$busca = isset($_GET['busca']) ? $mysqli->real_escape_string($_GET['busca']) : "";

// Query com Filtro
$sql_code = "SELECT * FROM tipos 
             WHERE NOME LIKE '%$busca%' 
             ORDER BY NOME ASC"; 
$sql_query = $mysqli->query($sql_code) or die($mysqli->error);
$total = $sql_query->num_rows;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Tipos - Sistema</title>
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
        td a { color: blue; font-weight: normal; }
        td a[href*="excluir"] { color: red; }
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
                <li><a href="usuarios_lista.php">Usuários</a></li>
                <li><a href="logout.php" class="btn-sair">Sair</a></li>
            </ul>
        </nav>
        <main>
            <h2>Tipos Cadastrados</h2>
            <a href="tipos_cadastrar.php" class="btn-novo"> + Novo Tipo</a>

            <!-- FORMULÁRIO DE BUSCA -->
            <form action="" method="GET" class="busca-box">
                <input type="text" name="busca" placeholder="Pesquisar tipos..." value="<?php echo $busca; ?>">
                <button type="submit" class="btn-lupa">🔍</button>
                <a href="tipos_lista.php" class="btn-limpar">Limpar</a>
                <div class="qtd-registros">Total: <?php echo $total; ?></div>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome do Tipo</th>
                        <th>Controla Espaços</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($tipo = $sql_query->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $tipo['ID']; ?></td>
                        <td><?php echo $tipo['NOME']; ?></td>
                        <td><?php echo $tipo['CONTROLA_ESPACOS']; ?></td>
                        <td>
                            <a href="tipos_editar.php?id=<?php echo $tipo['ID']; ?>">Editar</a> | 
                            <a href="tipos_excluir.php?id=<?php echo $tipo['ID']; ?>" onclick="return confirm('Tem certeza?')">Excluir</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
