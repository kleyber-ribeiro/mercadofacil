<?php

require_once "../bootstrap.php";

verificarLogin();

$id = (int)$_POST["id"];

$nome = trim($_POST["nome"]);

$ativo = (int)$_POST["ativo"];

/*
|--------------------------------------------------------------------------
| Verifica duplicidade
|--------------------------------------------------------------------------
*/

$sql = "

SELECT id

FROM categorias

WHERE nome=?

AND id<>?

";

$stmt = $pdo->prepare($sql);

$stmt->execute([

    $nome,
    $id

]);

if($stmt->rowCount()>0){

    echo "<script>

        alert('Já existe uma categoria com este nome.');

        history.back();

    </script>";

    exit();

}

/*
|--------------------------------------------------------------------------
| Atualiza
|--------------------------------------------------------------------------
*/

$sql = "

UPDATE categorias

SET

nome=?,

ativo=?

WHERE id=?

";

$stmt=$pdo->prepare($sql);

$stmt->execute([

$nome,

$ativo,

$id

]);

header("Location:index.php");

exit();