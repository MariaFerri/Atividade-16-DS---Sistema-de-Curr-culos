<?php
require_once 'ConexaoBD.php';

class Usuario {
  private $idusuario;
  private $nome;
  private $cpf;
  private $email;
  private $senha;
  private $dataNascimento;

  // Getters e Setters
  public function getID() { return $this->idusuario; }
  public function setID($id) { $this->idusuario = $id; }

  public function getNome() { return $this->nome; }
  public function setNome($n) { $this->nome = $n; }

  public function getCPF() { return $this->cpf; }
  public function setCPF($c) { $this->cpf = $c; }

  public function getEmail() { return $this->email; }
  public function setEmail($e) { $this->email = $e; }

  public function getSenha() { return $this->senha; }
  public function setSenha($s) { $this->senha = $s; }

  public function getDataNascimento() { return $this->dataNascimento; }
  public function setDataNascimento($d) { $this->dataNascimento = $d; }

  // Inserir usuário no BD (usando prepared statement)
  public function inserirBD() {
    $c = new ConexaoBD();
    $conn = $c->conectar();

    // Se desejar, é melhor salvar a senha com hash:
    // $senhaHash = password_hash($this->senha, PASSWORD_DEFAULT);
    // Aqui deixei sem hash para manter compatibilidade, mas recomendo o hash.
    $sql = "INSERT INTO usuario (nome, cpf, email, senha, dataNascimento)
            VALUES (?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
      $stmt->bind_param('sssss', $this->nome, $this->cpf, $this->email, $this->senha, $this->dataNascimento);
      $ok = $stmt->execute();
      if ($ok) {
        $this->idusuario = $stmt->insert_id;
        $stmt->close();
        return true;
      } else {
        $stmt->close();
        return false;
      }
    } else {
      return false;
    }
  }

  // Atualizar usuário no BD (método solicitado)
  public function atualizarBD() {
    // Precisa ter o idusuario definido
    if (empty($this->idusuario)) {
      return false;
    }

    $c = new ConexaoBD();
    $conn = $c->conectar();

    // Atualiza nome, cpf, email e dataNascimento — não altera senha aqui
    $sql = "UPDATE usuario
            SET nome = ?, cpf = ?, email = ?, dataNascimento = ?
            WHERE idusuario = ?";

    if ($stmt = $conn->prepare($sql)) {
      $stmt->bind_param('ssssi', $this->nome, $this->cpf, $this->email, $this->dataNascimento, $this->idusuario);
      $ok = $stmt->execute();
      $affected = $stmt->affected_rows;
      $stmt->close();
      return $ok; // true se executou (mesmo que 0 linhas afetadas), false se erro
    } else {
      return false;
    }
  }

  // Listar todos os usuários
  public function listarTodosBD() {
    $c = new ConexaoBD();
    $conn = $c->conectar();
    $sql = "SELECT * FROM usuario";
    return $conn->query($sql);
  }

  // Carregar usuário pelo CPF (necessário para login)
  public function carregarUsuario($cpf) {
    $c = new ConexaoBD();
    $conn = $c->conectar();

    $sql = "SELECT * FROM usuario WHERE cpf = ? LIMIT 1";
    if ($stmt = $conn->prepare($sql)) {
      $stmt->bind_param('s', $cpf);
      $stmt->execute();
      $result = $stmt->get_result();
      if ($row = $result->fetch_assoc()) {
          $this->idusuario = $row['idusuario'];
          $this->nome = $row['nome'];
          $this->cpf = $row['cpf'];
          $this->email = $row['email'];
          $this->senha = $row['senha'];
          $this->dataNascimento = $row['dataNascimento'];
          $stmt->close();
          return true;
      } else {
          $stmt->close();
          return false;
      }
    } else {
      return false;
    }
  }

}
?>
