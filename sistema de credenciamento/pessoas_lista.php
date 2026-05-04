<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }
if(!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }

// Lógica de Busca
$busca = isset($_GET['busca']) ? $mysqli->real_escape_string($_GET['busca']) : "";

// Query com Filtro (Busca por Nome da Pessoa ou Nome da Empresa)
$sql_code = "SELECT p.*, e.NOME_FANTASIA as empresa_nome 
             FROM pessoas p 
             INNER JOIN empresas e ON p.EMPRESA_ID = e.ID 
             WHERE p.EXCLUIDO_EM IS NULL 
             AND (p.NOME LIKE '%$busca%' OR e.NOME_FANTASIA LIKE '%$busca%' OR p.CPF LIKE '%$busca%')
             ORDER BY p.NOME ASC";

$sql_query = $mysqli->query($sql_code) or die($mysqli->error);
$total = $sql_query->num_rows;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pessoas - Sistema</title>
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
        .foto-perfil { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <header><h1>Sistema de Credenciamento - 2026</h1></header>
    <div class="container">
        <nav>
            <ul>
                <li><a href="painel.php">Home</a></li>
                <li><a href="empresas_lista.php">Empresas</a></li>
                <li><a href="pessoas_lista.php" class="active">Pessoas</a></li>
                <li><a href="cargos_lista.php">Cargos</a></li>
                <li><a href="tipos_lista.php">Tipos</a></li>
                <li><a href="usuarios_lista.php">Usuários</a></li>
                <li><a href="logout.php" class="btn-sair">Sair</a></li>
            </ul>
        </nav>
        <main>
            <h2>Pessoas Cadastradas</h2>
            <a href="pessoas_cadastrar.php" class="btn-novo"> + Novo Cadastro</a>

            <!-- FORMULÁRIO DE BUSCA -->
            <form action="" method="GET" class="busca-box">
                <input type="text" name="busca" placeholder="Nome, Empresa ou CPF..." value="<?php echo $busca; ?>">
                <button type="submit" class="btn-lupa">🔍</button>
                <a href="pessoas_lista.php" class="btn-limpar">Limpar</a>
                <div class="qtd-registros">Resultados: <?php echo $total; ?></div>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nome</th>
                        <th>Empresa</th>
                        <th>CPF</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($pessoa = $sql_query->fetch_assoc()) { ?>
                    <tr>
                        <td>
                            <?php if(!empty($pessoa['FOTO'])) { ?>
                                <img src="<?php echo $pessoa['FOTO']; ?>" class="foto-perfil">
                            <?php } else { ?>
                                <img src="img/sem-foto.png" class="foto-perfil" alt="Sem foto">
                            <?php } ?>
                        </td>
                        <td><?php echo $pessoa['NOME']; ?></td>
                        <td><?php echo $pessoa['empresa_nome']; ?></td>
                        <td><?php echo $pessoa['CPF']; ?></td>
                        <td>
                            <a href="pessoas_editar.php?id=<?php echo $pessoa['ID']; ?>">Editar</a> | 
                            <a href="pessoas_excluir.php?id=<?php echo $pessoa['ID']; ?>" onclick="return confirm('Tem certeza?')">Excluir</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
