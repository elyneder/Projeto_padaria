<?php 
include 'conexao.php';
header("Content-Type: application/json; charset=UTF-8");

$acao = $_GET['acao'] ?? '';

if ($acao === 'cadastrar') {
  $nome = trim($_POST['nome'] ?? '');
  $preco = trim($_POST['preco'] ?? '');
  $quantidade = trim($_POST['quantidade'] ?? '');
  $marca = trim($_POST['marca'] ?? '');

  // 🔹 Validação no servidor (reforço da do JavaScript)
  if ($nome === '' || $preco === '' || $quantidade === '') {
    echo json_encode(["erro" => "Campos obrigatórios não preenchidos"]);
    exit;
  }

  $stmt = $conn->prepare("INSERT INTO produtos (nome, preco, quantidade, marca) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("sdis", $nome, $preco, $quantidade, $marca);
  $stmt->execute();

  echo json_encode(["status" => "ok"]);
  exit;
}

if ($acao === 'listar') {
  $dados = $conn->query("SELECT * FROM produtos ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
  echo json_encode($dados);
  exit;
}

if ($acao === 'editar') {
  $id = $_POST['id'] ?? '';
  $nome = trim($_POST['nome'] ?? '');
  $preco = trim($_POST['preco'] ?? '');
  $quantidade = trim($_POST['quantidade'] ?? '');
  $marca = trim($_POST['marca'] ?? '');

  if ($id === '' || $nome === '' || $preco === '' || $quantidade === '') {
    echo json_encode(["erro" => "Campos obrigatórios não preenchidos"]);
    exit;
  }

  $stmt = $conn->prepare("UPDATE produtos SET nome=?, preco=?, quantidade=?, marca=? WHERE id=?");
  $stmt->bind_param("sdisi", $nome, $preco, $quantidade, $marca, $id);
  $stmt->execute();

  echo json_encode(["status" => "ok"]);
  exit;
}

if ($acao === 'excluir') {
  $id = $_GET['id'] ?? '';
  if ($id === '') {
    echo json_encode(["erro" => "ID inválido"]);
    exit;
  }

  $stmt = $conn->prepare("DELETE FROM produtos WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();

  echo json_encode(["status" => "ok"]);
  exit;
}

echo json_encode(["erro" => "Ação inválida"]);
