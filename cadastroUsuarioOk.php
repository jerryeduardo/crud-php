<?php
//abre conexao com o banco 
require_once 'conectarBanco.php';

$nmUsuario = $_POST["nmUsuario"];
$senha = $_POST["senha"];

//monta sql para o banco de dados
$sql = "INSERT INTO usuario (nmUsuario, senha) VALUES ('" . $nmUsuario . "','" . $senha . "')";

$mysqli->query($sql);
// echo "New record has id: " . $mysqli -> insert_id;
$mysqli->close();

header('Location: listaUsuarios.php');
