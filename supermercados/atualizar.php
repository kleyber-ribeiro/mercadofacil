<?php

require_once "../bootstrap.php";

verificarLogin();

$id        = (int)$_POST["id"];
$nome      = trim($_POST["nome"]);
$cidade    = trim($_POST["cidade"]);
$endereco  = trim($_POST["endereco"]);
$telefone  = trim($_POST["telefone"]);
$ativo     = (int)$_POST["ativo"];

$stmt = $pdo->prepare("
SELECT id
FROM supermercados
WHERE nome=?
AND id<>?
");

$stmt->execute([
    $nome,
    $id
]);

if($stmt->rowCount()>0){

    echo "<script>

    alert('Já existe um supermercado com este nome.');

    history.back();

    </script>";

    exit();

}

$stmt = $pdo->prepare("
UPDATE supermercados
SET
nome=?,
cidade=?,
endereco=?,
telefone=?,
ativo=?
WHERE id=?
");

$stmt->execute([
    $nome,
    $cidade,
    $endereco,
    $telefone,
    $ativo,
    $id
]);

header("Location:index.php");
exit();