<?php
//abre conexao com o banco 
require_once 'conectarBanco.php';

$idUsuario = $_GET["idUsuario"];
echo "idUsuario = " . $idUsuario;
//monta sql para o banco de dados ,
$sql = "DELETE FROM usuario where idUsuario = " . $idUsuario;

$mysqli -> query($sql);
// echo "New record has id: " . $mysqli -> insert_id;
$mysqli -> close();

header('Location: listaUsuarios.php');