<?php
//abre conexao com o banco
require_once 'conectarBanco.php';

//echo var_dump($_POST); 
//recebe o valor passado do formulario name="usuario" e name="senha"
$nmUsuario = $_POST["nmUsuario"]; 
$senha = $_POST["senha"];
//$email = $_POST["email"];

//monta sql para o banco de dados 
$sql = "SELECT * FROM usuario where nmUsuario = '$nmUsuario' and senha = '$senha'";

$valido = false; 

$result = $mysqli -> query($sql); 

if ($result) {
  if ($row = $result -> fetch_row()) {
    print_r($row);
    echo "<br><br>";
    $valido=true;
  }

  $result -> free_result();
}

$mysqli -> close();

if ($valido==true)
  {
	//echo 'usuario valido!'; 
	header('Location: menuprincipal.php');
  }
else
	{
		echo 'ERRO: usuario invalido!';
	//header('Location: index.php?login=erro');
 	}	

?>