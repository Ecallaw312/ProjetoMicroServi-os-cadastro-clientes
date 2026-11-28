<?php
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/../conexao.php";
$busca = trim($_GET["busca"] ?? "");
if ($busca !== "") {
    $termo = "%" . $busca . "%";
    $sql = "SELECT id, nome, endereco, telefone, email FROM cliente WHERE nome LIKE ? OR telefone LIKE ? OR email LIKE ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $termo, $termo, $termo);
} else {
    $sql = "SELECT id, nome, endereco, telefone, email FROM cliente ORDER BY id DESC";
    $stmt = mysqli_prepare($conexao, $sql);
}
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$clientes = [];
while ($cliente = mysqli_fetch_assoc($resultado)) $clientes[] = $cliente;
echo json_encode(["sucesso" => true, "clientes" => $clientes], JSON_UNESCAPED_UNICODE);
mysqli_stmt_close($stmt);
mysqli_close($conexao);
?>
