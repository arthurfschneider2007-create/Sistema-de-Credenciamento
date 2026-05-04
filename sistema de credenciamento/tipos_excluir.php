<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }
if(!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }

// Pega o ID da URL
$id = intval($_GET['id']);

// Deleta o registro do banco
$sql_code = "DELETE FROM tipos WHERE ID = '$id'";

if($mysqli->query($sql_code)) {
    header("Location: tipos_lista.php");
    exit();
} else {
    echo "
    <script>
        alert('Não foi possível excluir este tipo. Verifique se ele está sendo usado por alguma pessoa.');
        location.href='tipos_lista.php';
    </script>";
}
?>
