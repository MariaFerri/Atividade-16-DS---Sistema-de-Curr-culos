<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Usuários Cadastrados</title>
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f1f1f1;
    }
    h1 {
      background-color: #00bcd4;
      color: white;
      padding: 15px;
      border-radius: 5px;
    }
    .w3-table-all {
      margin-top: 30px;
      border-radius: 10px;
      overflow: hidden;
    }
    button.w3-button {
      border-radius: 8px;
    }
  </style>
</head>
<body>

  <div class="w3-container w3-center">
    <h1>Lista de Usuários Cadastrados no Sistema</h1>
  </div>

  <div class="w3-container w3-padding">
    <table class="w3-table-all w3-centered w3-hoverable">
      <thead>
        <tr class="w3-blue">
          <th>Código</th>
          <th>Nome</th>
          <th>Visualizar</th>
        </tr>
      </thead>

      <tbody>
        <?php
          require_once '../Controller/UsuarioController.php';
          $uc = new UsuarioController();
          $res = $uc->listarTodosBD();

          if ($res) {
            while ($r = $res->fetch_object()) {
              echo "<tr>
                      <td>{$r->idusuario}</td>
                      <td>{$r->nome}</td>
                      <td>
                        <form action='ADMVisualizarCadastro.php' method='get'>
                          <input type='hidden' name='id' value='{$r->idusuario}'>
                          <button class='w3-button w3-blue w3-round-large'>
                            <i class='fa fa-eye'></i>
                          </button>
                        </form>
                      </td>
                    </tr>";
            }
          }
        ?>
      </tbody>
    </table>
  </div>

  <div class="w3-center w3-margin-top">
    <form action="../Controller/Navegacao.php" method="post">
      <button name="btnVoltar" class="w3-button w3-blue w3-round-large">Voltar</button>
    </form>
  </div>

</body>
</html>
