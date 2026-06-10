<?php

require_once "../bootstrap.php";

verificarLogin();

$categoria_id    = (int)($_POST["categoria_id"] ?? 0);
$nome            = trim($_POST["nome"] ?? "");
$marca           = trim($_POST["marca"] ?? "");
$unidade_medida  = trim($_POST["unidade_medida"] ?? "");
$codigo_barras   = trim($_POST["codigo_barras"] ?? "");
$descricao       = trim($_POST["descricao"] ?? "");
$ativo           = (int)($_POST["ativo"] ?? 1);

if ($categoria_id == 0 || $nome == "") {

    header("Location: novo.php");
    exit();

}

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
");

$stmt->execute([
    $categoria_id,
    $nome
]);

if($stmt->rowCount()>0){

    echo "<script>

        alert('Este produto já está cadastrado nesta categoria.');

        history.back();

    </script>";

    exit();

}

$stmt = $pdo->prepare("
INSERT INTO produtos
(
categoria_id,
nome,
marca,
unidade_medida,
codigo_barras,
descricao,
ativo
)
VALUES
(
?,?,?,?,?,?,?
)
");

$stmt->execute([
    $categoria_id,
    $nome,
    $marca,
    $unidade_medida,
    $codigo_barras,
    $descricao,
    $ativo
]);

header("Location:index.php");
exit();