<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "meu_projeto";

$mysqli = new mysqli($host, $usuario, $senha, $banco);

if ($mysqli->connect_errno) {
    echo "Falha ao conectar: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
}
?>
