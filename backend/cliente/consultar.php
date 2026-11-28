<?php
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/../conexao.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    echo json_encode(["sucesso" => false, "mensagem" => "Informe um ID válido."], JSON_UNESCAPED_UNICODE);
    exit;
}
$sql = "SELECT id, nome, endereco, telefone, email FROM cliente WHERE id = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$cliente = mysqli_fetch_assoc($resultado);
if (!$cliente) {
    http_response_code(404);
    echo json_encode(["sucesso" => false, "mensagem" => "Cliente não encontrado."], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(["sucesso" => true, "cliente" => $cliente], JSON_UNESCAPED_UNICODE);
}
mysqli_stmt_close($stmt);
mysqli_close($conexao);
?>
