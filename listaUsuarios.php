<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Lista de Usuários</title>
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
        margin-top: 30px;
        text-align: center;
      }

      .cadastro{
        margin-bottom: 30px;
        text-align: center;
      }
      
      .cadastro > a{
        margin: 0 20px;
      }

      .link{
        margin: 0 4px;
      }
   </style>

</head>

<body>
  <h1>Lista de Usuários</h1>
  <br>
  <div class="cadastro">
    <a href="cadastroUsuario.php">Cadastrar Usuário</a>
    <a href="menuPrincipal.php">Voltar ao Menu</a>
  </div>

  <div class="container">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Ações</th>
          <th>Id</th>
          <th>Usuário</th>
        </tr>
      </thead>
      <tbody>
        <?php
        require_once 'conectarBanco.php';
        $sql = "SELECT * FROM usuario";
        if ($result = $mysqli -> query($sql)) {
          while ($row = $result -> fetch_assoc()) {
            echo "<tr><td>
                  <a href='alterarUsuario.php?idUsuario=" . $row["idUsuario"] . "'>
                      <span class='glyphicon glyphicon-pencil'>Alterar</span>
                  </a>

                  <span> / </span>

                  <a href='excluirUsuarioOk.php?idUsuario=" . $row["idUsuario"] . "'>
                      <span class='glyphicon glyphicon-remove'>Excluir</span>
                  </a>
                  
                  </td><td>"
              . $row["idUsuario"] .
              "</td><td>"
              . $row["nmUsuario"] .
              "</td><td>";
          }
          $result -> free_result();
        }
        $mysqli -> close();
        ?>
      </tbody>
    </table>
  </div>

</body>
</html>