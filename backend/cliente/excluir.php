<?php
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/../conexao.php";
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    echo json_encode(["sucesso" => false, "mensagem" => "ID inválido."], JSON_UNESCAPED_UNICODE);
    exit;
}
$sql = "DELETE FROM cliente WHERE id = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
if (mysqli_stmt_affected_rows($stmt) > 0) {
    echo json_encode(["sucesso" => true, "mensagem" => "Cliente excluído com sucesso."], JSON_UNESCAPED_UNICODE);
} else {
    http_response_code(404);
    echo json_encode(["sucesso" => false, "mensagem" => "Cliente não encontrado."], JSON_UNESCAPED_UNICODE);
}
mysqli_stmt_close($stmt);
mysqli_close($conexao);
?>
