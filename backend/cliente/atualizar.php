<?php
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/../conexao.php";
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$nome = trim($_POST["nome"] ?? "");
$endereco = trim($_POST["endereco"] ?? "");
$telefone = trim($_POST["telefone"] ?? "");
$email = trim($_POST["email"] ?? "");
if (!$id || $id < 1 || $nome === "" || $endereco === "" || $telefone === "" || $email === "") {
    http_response_code(400);
    echo json_encode(["sucesso" => false, "mensagem" => "Confira o ID e preencha todos os campos."], JSON_UNESCAPED_UNICODE);
    exit;
}
$sql = "UPDATE cliente SET nome = ?, endereco = ?, telefone = ?, email = ? WHERE id = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "ssssi", $nome, $endereco, $telefone, $email, $id);
mysqli_stmt_execute($stmt);
$alterados = mysqli_stmt_affected_rows($stmt);
if ($alterados > 0) {
    echo json_encode(["sucesso" => true, "mensagem" => "Dados do cliente atualizados."], JSON_UNESCAPED_UNICODE);
} elseif ($alterados === 0) {
    // Pode ser que os dados sejam iguais; verifica se o ID existe.
    $verifica = mysqli_prepare($conexao, "SELECT id FROM cliente WHERE id = ?");
    mysqli_stmt_bind_param($verifica, "i", $id);
    mysqli_stmt_execute($verifica);
    mysqli_stmt_store_result($verifica);
    if (mysqli_stmt_num_rows($verifica) > 0) {
        echo json_encode(["sucesso" => true, "mensagem" => "Nenhuma alteração foi necessária."], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(404);
        echo json_encode(["sucesso" => false, "mensagem" => "Cliente não encontrado."], JSON_UNESCAPED_UNICODE);
    }
    mysqli_stmt_close($verifica);
} else {
    http_response_code(500);
    echo json_encode(["sucesso" => false, "mensagem" => "Erro ao atualizar cliente."], JSON_UNESCAPED_UNICODE);
}
mysqli_stmt_close($stmt);
mysqli_close($conexao);
?>
