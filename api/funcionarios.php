<?php
include 'conexao.php';
header("Content-Type: application/json");

$acao = $_GET['acao'] ?? '';

if ($acao === 'cadastrar') {
  $nome = $_POST['nome'];
  $turno = $_POST['turno'];
  $usuario = $_POST['usuario'];
  $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

  $stmt = $conn->prepare("INSERT INTO funcionarios (nome, turno, usuario, senha) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $nome, $turno, $usuario, $senha);
  $stmt->execute();

  echo json_encode(["status" => "ok"]);
  exit;
}

if ($acao === 'login') {
  $usuario = $_POST['usuario'];
  $senha = $_POST['senha'];

  $stmt = $conn->prepare("SELECT senha FROM funcionarios WHERE usuario = ?");
  $stmt->bind_param("s", $usuario);
  $stmt->execute();
  $res = $stmt->get_result()->fetch_assoc();

  if ($res && password_verify($senha, $res['senha'])) {
    echo json_encode(["status" => "ok"]);
  } else {
    echo json_encode(["status" => "erro"]);
  }
  exit;
}

if ($acao === 'listar') {
  $dados = $conn->query("SELECT id, nome, turno, usuario FROM funcionarios")->fetch_all(MYSQLI_ASSOC);
  echo json_encode($dados);
  exit;
}
?>
