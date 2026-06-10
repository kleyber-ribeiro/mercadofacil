<?php

require_once "../bootstrap.php";

verificarLogin();

$id               = (int)$_POST["id"];
$produto_id       = (int)$_POST["produto_id"];
$supermercado_id  = (int)$_POST["supermercado_id"];
$preco            = str_replace(",", ".", $_POST["preco"]);
$observacao       = trim($_POST["observacao"]);

$stmt = $pdo->prepare("
UPDATE precos
SET
produto_id=?,
supermercado_id=?,
preco=?,
observacao=?
WHERE id=?
");

$stmt->execute([
    $produto_id,
    $supermercado_id,
    $preco,
    $observacao,
    $id
]);

header("Location:index.php");
exit();