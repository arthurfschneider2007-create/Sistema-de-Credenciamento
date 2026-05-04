<?php
include('conexao.php');
if(!isset($_SESSION)) { session_start(); }
if(!isset($_SESSION['id'])) { header("Location: index.php"); exit(); }

$id = intval($_GET['id']);

// Primeiro buscamos o ID da empresa para saber para onde voltar depois de excluir
$sql_user = $mysqli->query("SELECT EMPRESA_ID FROM usuarios WHERE ID = '$id'");
$usuario = $sql_user->fetch_assoc();
$empresa_id = $usuario['EMPRESA_ID'];

if($mysqli->query("DELETE FROM usuarios WHERE ID = '$id'")) {
    header("Location: usuarios_lista.php?empresa_id=" . $empresa_id);
    exit();
} else {
    echo "Erro ao excluir.";
}
?>
