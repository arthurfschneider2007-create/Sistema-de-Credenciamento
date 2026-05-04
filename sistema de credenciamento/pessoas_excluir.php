<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }

$id = intval($_GET['id']);

$sql_code = "UPDATE pessoas SET EXCLUIDO_EM = NOW() WHERE ID = '$id'";

if($mysqli->query($sql_code)) {
    header("Location: pessoas_lista.php");
} else {
    echo "Erro ao excluir: " . $mysqli->error;
}
?>
