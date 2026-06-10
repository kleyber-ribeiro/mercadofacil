<?php

require_once "../bootstrap.php";

verificarLogin();

$produto_id       = (int)($_POST["produto_id"] ?? 0);
$supermercado_id  = (int)($_POST["supermercado_id"] ?? 0);
$preco            = str_replace(",", ".", $_POST["preco"] ?? "0");
$observacao       = trim($_POST["observacao"] ?? "");
$usuario_id       = $_SESSION["usuario"]["id"];

if ($produto_id == 0 || $supermercado_id == 0 || $preco <= 0) {

    header("Location: novo.php");
    exit();

}

$stmt = $pdo->prepare("
INSERT INTO precos
(
produto_id,
supermercado_id,
usuario_id,
preco,
observacao
)
VALUES
(
?,?,?,?,?
)
");

$stmt->execute([
    $produto_id,
    $supermercado_id,
    $usuario_id,
    $preco,
    $observacao
]);

header("Location:index.php");
exit();