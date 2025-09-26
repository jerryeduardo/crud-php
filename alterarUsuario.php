<?php
  // abre conexao com o banco 
  require_once 'conectarBanco.php';
  $idUsuario = $_GET["idUsuario"];
  $sql = "SELECT idUsuario,nmUsuario,senha FROM usuario where idUsuario = " .$idUsuario;
  // echo $sql;
  //echo "<br><br>";
  $result = $mysqli -> query($sql);
  // echo "New record has id: " . $mysqli -> insert_id;
  $row = $result -> fetch_assoc();
  $idUsuario = $row["idUsuario"];
  $nmUsuario = $row["nmUsuario"];
  $senha = $row["senha"];
  $result -> free_result();
  $mysqli -> close();
  //echo "nmUsuario = ".$nmUsuario; 
?>

<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Alterar Usuário</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

  <style>
      *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      h1{
        margin: 30px 0;
        text-align: center;
      }

      .link{
        margin: 0 4px;
      }
   </style>

</head>

<body>
  <h1>Alterar Usuário</h1>

  <div class="container">
    <form method="POST" action="UsuarioAlterarOk.php">
      <input type="hiddem" class="form-control" id="idUsuario" name="idUsuario" value="<?php echo $idUsuario; ?>" required>
      <div class="form-group">
        <label for="nmUsuario">Usuário:</label>
        <input type="text" class="form-control" id="nmUsuario" placeholder="Digite usuário" name="nmUsuario" value="<?php echo $nmUsuario; ?>" required>
      </div>

      <div class="form-group">
        <label for="senha">Senha:</label>
        <input type="password" class="form-control" id="senha" placeholder="Digite senha" name="senha" value="<?php echo $senha; ?>" required>
      </div>

      <button type="submit" class="btn btn-primary">Alterar</button>
    </form>
  </div>

</body>
</html>