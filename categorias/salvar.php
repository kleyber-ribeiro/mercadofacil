<?php

require_once "../bootstrap.php";

verificarLogin();

/*
|--------------------------------------------------------------------------
| Recebe os dados do formulário
|--------------------------------------------------------------------------
*/

$nome   = trim($_POST["nome"] ?? "");
$ativo  = (int)($_POST["ativo"] ?? 1);

/*
|--------------------------------------------------------------------------
| Validação
|--------------------------------------------------------------------------
*/

if ($nome == "") {

    header("Location: novo.php");
    exit();

}

/*
|--------------------------------------------------------------------------
| Verifica se já existe uma categoria com este nome
|--------------------------------------------------------------------------
*/

$sql = "SELECT id FROM categorias WHERE nome = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$nome]);

if ($stmt->rowCount() > 0) {

    echo "<script>

        alert('Já existe uma categoria com este nome.');

        history.back();

    </script>";

    exit();

}

/*
|--------------------------------------------------------------------------
| Salva
|--------------------------------------------------------------------------
*/

$sql = "

INSERT INTO categorias
(
    nome,
    ativo
)

VALUES
(
    ?,
    ?

)

";

$stmt = $pdo->prepare($sql);

$stmt->execute([

    $nome,
    $ativo

]);

header("Location: index.php");

exit();