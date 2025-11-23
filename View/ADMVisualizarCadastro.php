<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Visualizar Cadastro</title>
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
  <style>
    body {
      background-color: #f1f1f1;
      font-family: Arial, sans-serif;
    }
    h2 {
      background-color: #00bcd4;
      color: white;
      padding: 12px;
      text-align: center;
      border-radius: 5px;
    }
    .info-box {
      background-color: white;
      padding: 15px;
      border-radius: 8px;
      width: 70%;
      margin: 20px auto;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    .w3-table-all {
      width: 70%;
      margin: 20px auto;
      border-radius: 10px;
      overflow: hidden;
    }
    .section-title {
      background-color: #00bcd4;
      color: white;
      text-align: center;
      padding: 8px;
      border-radius: 5px;
    }
  </style>
</head>
<body>

<?php
require_once '../Model/ConexaoBD.php';
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$c = new ConexaoBD();
$conn = $c->conectar();
$sql = "SELECT * FROM usuario WHERE idusuario = '$id'";
$r = $conn->query($sql)->fetch_object();
?>

<?php if ($r): ?>
  <h2><?php echo $r->nome; ?> Currículo</h2>

  <div class="info-box w3-text-blue">
    <p><b>NOME:</b> <?php echo $r->nome; ?></p>
    <p><b>CPF:</b> <?php echo $r->cpf; ?></p>
    <p><b>EMAIL:</b> <?php echo $r->email; ?></p>
    <p><b>DATA DE NASCIMENTO:</b> <?php echo $r->dataNascimento; ?></p>
  </div>

  <!-- Formação Acadêmica -->
  <h3 class="section-title">Formação Acadêmica</h3>
  <table class="w3-table-all w3-centered">
    <thead>
      <tr class="w3-blue"><th>Início</th><th>Fim</th><th>Descrição</th></tr>
    </thead>
    <tbody>
      <?php
        $sqlFA = "SELECT * FROM formacaoacad WHERE idusuario = '$id'";
        $resFA = $conn->query($sqlFA);
        if ($resFA->num_rows > 0) {
          while ($fa = $resFA->fetch_object()) {
            echo "<tr><td>{$fa->inicio}</td><td>{$fa->fim}</td><td>{$fa->descricao}</td></tr>";
          }
        } else {
          echo "<tr><td colspan='3'>Nenhum registro encontrado</td></tr>";
        }
      ?>
    </tbody>
  </table>

  <!-- Experiência Profissional -->
  <h3 class="section-title">Experiência Profissional</h3>
  <table class="w3-table-all w3-centered">
    <thead>
      <tr class="w3-blue"><th>Início</th><th>Fim</th><th>Empresa</th><th>Descrição</th></tr>
    </thead>
    <tbody>
      <?php
        $sqlEP = "SELECT * FROM experienciaprofissional WHERE idusuario = '$id'";
        $resEP = $conn->query($sqlEP);
        if ($resEP->num_rows > 0) {
          while ($ep = $resEP->fetch_object()) {
            echo "<tr><td>{$ep->inicio}</td><td>{$ep->fim}</td><td>{$ep->empresa}</td><td>{$ep->descricao}</td></tr>";
          }
        } else {
          echo "<tr><td colspan='4'>Nenhum registro encontrado</td></tr>";
        }
      ?>
    </tbody>
  </table>

  <div class="w3-center">
    <form action="ADMListarCadastrados.php" method="get">
      <button class="w3-button w3-blue w3-round-large">Voltar</button>
    </form>
  </div>

<?php else: ?>
  <div class="w3-container w3-center w3-text-red">
    <h3>Usuário não encontrado.</h3>
    <a href="ADMListarCadastrados.php" class="w3-button w3-blue w3-round-large">Voltar</a>
  </div>
<?php endif; ?>

</body>
</html>
