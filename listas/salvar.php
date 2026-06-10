<?php

require_once "../bootstrap.php";

verificarLogin();

$nome = trim($_POST["nome"] ?? "");
$descricao = trim($_POST["descricao"] ?? "");

if($nome==""){

    header("Location:nova.php");
    exit();

}

$stmt = $pdo->prepare("
INSERT INTO listas_compra
(
usuario_id,
nome,
descricao
)
VALUES
(
?,?,?
)
");

$stmt->execute([
    $_SESSION["usuario"]["id"],
    $nome,
    $descricao
]);

header("Location:index.php");
exit();