<?php
if(!isset($_SESSION)) { session_start(); }

if(!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Credenciamento</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; display: flex; flex-direction: column; height: 100vh; }
        header { background: #333; color: white; padding: 15px; text-align: center; }
        .container { display: flex; flex: 1; }
        nav { width: 200px; background: #f4f4f4; padding: 20px; border-right: 1px solid #ddd; }
        main { flex: 1; padding: 20px; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: center; }
        main h2 { font-size: 2.5em; margin-bottom: 20px; }
        main p { font-size: 1.5em; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 15px; }
        a { text-decoration: none; color: #333; font-weight: bold; }
        a:hover { color: blue; }
        .btn-sair { color: red; margin-top: 30px; display: block; }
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
                <li><a href="pessoas_lista.php">Pessoas</a></li>
                <li><a href="cargos_lista.php">Cargos</a></li>
                <li><a href="tipos_lista.php">Tipos</a></li>
                <li><a href="usuarios_lista.php">Usuários</a></li>
                <li><a href="logout.php" class="btn-sair">Sair</a></li>
            </ul>
        </nav>

        <main>
            <h2>Bem-vindo, <?php echo $_SESSION['nome']; ?>!</h2>
            <p>Selecione uma opção no menu ao lado para começar.</p>
        </main>
    </div>

</body>
</html>
