<?php
//abre conexao com o banco 
require_once 'conectarBanco.php';

$idProduto = $_POST["idProduto"];
$cdProduto = $_POST["cdProduto"];
$nmProduto = $_POST["nmProduto"];
$EAN = $_POST["EAN"];
$ValorUnitario = $_POST["ValorUnitario"];

//monta sql para o banco de dados
$sql = "UPDATE produto SET cdProduto = '" . $cdProduto . "', nmProduto = '" . $nmProduto . "', 
EAN = '" . $EAN . "', ValorUnitario ='" . $ValorUnitario . "' WHERE idProduto = " . $idProduto;

$mysqli->query($sql);
$mysqli->close();

header('Location: listaProdutos.php');
