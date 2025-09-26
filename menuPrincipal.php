<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Portal</title>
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
  <h1>Seja Bem Vindo!</h1>
  
  <div class="container">
    <ul class="nav nav-pills">
      <li class="nav-item link">
        <a class="nav-link active" href="listaProdutos.php">Lista de Produtos</a>
      </li>
      <li class="nav-item link">
        <a class="nav-link active" href="listaUsuarios.php">Lista de Usuários</a>
      </li>
      <li class="nav-item dropdown link">
        <a class="nav-link active dropdown-toggle" data-toggle="dropdown" href="#">Cadastro</a>
        <div class="dropdown-menu">
          <a class="dropdown-item" href="cadastroProduto.php">Produto</a>
          <a class="dropdown-item" href="cadastroUsuario.php">Usuário</a>
      </li>
    </ul>
  </div> 

</body>
</html>