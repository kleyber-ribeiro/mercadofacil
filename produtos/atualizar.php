<?php

require_once "../bootstrap.php";

verificarLogin();

$id               = (int)$_POST["id"];
$categoria_id     = (int)$_POST["categoria_id"];
$nome             = trim($_POST["nome"]);
$marca            = trim($_POST["marca"]);
$unidade_medida   = trim($_POST["unidade_medida"]);
$codigo_barras    = trim($_POST["codigo_barras"]);
$descricao        = trim($_POST["descricao"]);
$ativo            = (int)$_POST["ativo"];

/*
|--------------------------------------------------------------------------
| Verifica duplicidade
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
SELECT id
FROM produtos
WHERE categoria_id=?
AND nome=?
AND id<>?
");

$stmt->execute([
    $categoria_id,
    $nome,
    $id
]);

if($stmt->rowCount()>0){

    echo "<script>

    alert('Já existe um produto com esse nome nesta categoria.');

    history.back();

    </script>";

    exit();

}

$stmt = $pdo->prepare("
UPDATE produtos
SET
categoria_id=?,
nome=?,
marca=?,
unidade_medida=?,
codigo_barras=?,
descricao=?,
ativo=?
WHERE id=?
");

$stmt->execute([
    $categoria_id,
    $nome,
    $marca,
    $unidade_medida,
    $codigo_barras,
    $descricao,
    $ativo,
    $id
]);

header("Location:index.php");
exit();