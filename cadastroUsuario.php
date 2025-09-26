<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Cadastro de Usuários</title>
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
  <h1>Cadastrar novo Usuário</h1>

    <div class="container">
      <form method="POST" action="cadastroUsuarioOk.php">
        <div class="form-group">
          <label for="nmUsuario">Usuário:</label>
          <input class="form-control" type="text" id="nmUsuario" placeholder="Digite usuario" name="nmUsuario" required>
        </div>

        <div class="form-group">
          <label for="senha">Senha:</label>
          <input class="form-control" type="password" id="senha" placeholder="Digite senha" name="senha" required>
        </div>

        <button type="submit" class="btn btn-primary">Cadastrar</button>
      </form>
    </div>

</body>
</html>