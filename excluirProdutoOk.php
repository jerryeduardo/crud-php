<?php
//abre conexao com o banco 
require_once 'conectarBanco.php';

$idProduto = $_GET["idProduto"];
echo "idProduto = " . $idProduto;
//monta sql para o banco de dados
$sql = "DELETE FROM produto where idProduto = " . $idProduto;

$mysqli -> query($sql);
// echo "New record has id: " . $mysqli -> insert_id;
$mysqli -> close();

header('Location: listaProdutos.php');