<!doctype html>
<html lang="pt-br">
<head>
   <meta charset="utf-8">
   <title>Acesso ao Portal</title>
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

   <style>
      *{
         margin: 0;
         padding: 0;
      }

      h1{
         margin: 50px 0;
         text-align: center;
      }

      input[type=submit]{
         float: right;
      }

      .container-width{
         width: 25%;
      }

      .btn-width{
         width: 45%;
      }
   </style>

</head>

<body>
	<h1>Acesso ao Portal</h1>

   <div class="container container-width">
      <form method="POST" action="validaLogin.php">
         <div class="form-group">
            <label for="usuario">Usuário:</label>
            <input class="form-control" id="usuario" type="text" name="nmUsuario">
         </div>
         <div class="form-group">
            <label for="senha">Senha:</label>
            <input class="form-control" id="senha" type="password" name="senha">
         </div>

         <br>

         <input class="btn btn-outline-secondary btn-width" type="reset" name="limpar" value="Limpar">
         <input class="btn btn-primary btn-width" type="submit" name="entrar" value="Entrar">
      </form>
   </div>

</body>
</html>