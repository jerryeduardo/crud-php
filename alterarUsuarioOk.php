<?php
//abre conexao com o banco 
require_once 'conectarBanco.php';

$idUsuario = $_POST["idUsuario"];
$nmUsuario = $_POST["nmUsuario"];
$senha = $_POST["senha"];

//monta sql para o banco de dados
$sql = "UPDATE  usuario SET nmUsuario = '" . $nmUsuario . "', senha ='" . $senha . "' WHERE idUsuario = " . $idUsuario;

$mysqli->query($sql);
$mysqli->close();

header('Location: listaUsuarios.php');
