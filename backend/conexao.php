<?php
$usuario = "root";
$senha = "";
$host = "localhost";
$bd = "bdms";
$porta = 3306;

$conexao = mysqli_connect($host, $usuario, $senha, $bd, $porta);
if (!$conexao) {
    http_response_code(500);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode(["sucesso" => false, "mensagem" => "Não foi possível conectar ao banco de dados."], JSON_UNESCAPED_UNICODE);
    exit;
}
mysqli_set_charset($conexao, "utf8");

?>
