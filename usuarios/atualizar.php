<?php

require_once "../bootstrap.php";

verificarLogin();

$id     = (int)$_POST["id"];
$nome   = trim($_POST["nome"]);
$email  = trim($_POST["email"]);
$senha  = trim($_POST["senha"]);
$ativo  = (int)$_POST["ativo"];

/*
|--------------------------------------------------------------------------
| Verifica se o e-mail pertence a outro usuário
|--------------------------------------------------------------------------
*/

$sql = "
SELECT id
FROM usuarios
WHERE email = ?
AND id <> ?
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $email,
    $id
]);

if ($stmt->rowCount() > 0) {

    echo "<script>

        alert('Este e-mail já pertence a outro usuário.');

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

UPDATE usuarios

SET

    nome = ?,

    email = ?,

    senha = ?,

    ativo = ?

WHERE id = ?

";

$stmt = $pdo->prepare($sql);

$stmt->execute([

    $nome,
    $email,
    $senha,
    $ativo,
    $id

]);

header("Location: index.php");

exit();