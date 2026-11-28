<?php
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/../conexao.php";


$nome = trim($_POST["nome"] ?? "");
$endereco = trim($_POST["endereco"] ?? "");
$telefone = trim($_POST["telefone"] ?? "");
$email = trim($_POST["email"] ?? "");

if ($nome === "" || $endereco === "" || $telefone === "" || $email === "") {
    http_response_code(400);
    echo json_encode(["sucesso" => false, "mensagem" => "Preencha todos os campos."], JSON_UNESCAPED_UNICODE);
    exit;
}


$sql = "INSERT INTO cliente (nome, endereco, telefone, email) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $nome, $endereco, $telefone, $email);
if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["sucesso" => true, "mensagem" => "Cliente cadastrado com sucesso!", "id" => mysqli_insert_id($conexao)], JSON_UNESCAPED_UNICODE);
} else {
    http_response_code(500);
    echo json_encode(["sucesso" => false, "mensagem" => "Erro ao cadastrar cliente."], JSON_UNESCAPED_UNICODE);
}
mysqli_stmt_close($stmt);
mysqli_close($conexao);
?>
