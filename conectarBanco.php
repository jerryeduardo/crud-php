<?php
 
//servidor, usuario, senha, bd;
$mysqli = new mysqli("localhost:3306","root","","crud");

//$mysqli -> connect_errno - Retorna o código de erro para a chamada de função mais recente
if ($mysqli -> connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
  exit();
}

?>