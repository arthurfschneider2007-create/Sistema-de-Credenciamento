<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }
if(!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }

$id = intval($_GET['id']);

if($id > 0) {
    $mysqli->query("DELETE FROM cargos WHERE ID = '$id'") or die($mysqli->error);
}

header("Location: cargos_lista.php");
exit();
?>
