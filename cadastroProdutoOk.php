<?php
//abre conexao com o banco 
require_once 'conectarBanco.php';

$cdProduto = $_POST["cdProduto"];
$nmProduto = $_POST["nmProduto"];
$EAN = $_POST["EAN"];
$ValorUnitario = $_POST["ValorUnitario"];

//monta sql para o banco de dados
$sql = "INSERT INTO produto (cdProduto, nmProduto, EAN, ValorUnitario) 
VALUES ('" . $cdProduto . "','" . $nmProduto . "','" . $EAN . "','" . $ValorUnitario . "')";

$mysqli->query($sql);
// echo "New record has id: " . $mysqli -> insert_id;
$mysqli->close();

header('Location: listaProdutos.php');