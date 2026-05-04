<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }

$id = intval($_GET['id']);

$sql_code = "UPDATE empresas SET EXCLUIDO_EM = NOW() WHERE ID = '$id'";

if($mysqli->query($sql_code)) {
    header("Location: empresas_lista.php");
} else {
    echo "Erro ao excluir: " . $mysqli->error;
}
?>
