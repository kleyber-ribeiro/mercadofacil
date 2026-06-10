<?php

require_once "../bootstrap.php";

verificarLogin();

/*
|--------------------------------------------------------------------------
| Recebe os dados do formulário
|--------------------------------------------------------------------------
*/

$nome   = trim($_POST["nome"] ?? "");
$email  = trim($_POST["email"] ?? "");
$senha  = trim($_POST["senha"] ?? "");
$ativo  = (int) ($_POST["ativo"] ?? 1);

/*
|--------------------------------------------------------------------------
| Validação simples
|--------------------------------------------------------------------------
*/

if ($nome == "" || $email == "" || $senha == "") {

    header("Location: novo.php");

    exit();

}

/*
|--------------------------------------------------------------------------
| Verifica se o e-mail já existe
|--------------------------------------------------------------------------
*/

$sql = "SELECT id FROM usuarios WHERE email = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$email]);

if ($stmt->rowCount() > 0) {

    echo "<script>
            alert('Já existe um usuário com este e-mail.');
            window.history.back();
          </script>";

    exit();

}

/*
|--------------------------------------------------------------------------
| Grava no banco
|--------------------------------------------------------------------------
*/

$sql = "

INSERT INTO usuarios
(
    nome,
    email,
    senha,
    ativo,
    data_cadastro
)

VALUES
(
    ?,
    ?,
    ?,
    ?,
    NOW()
)

";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $nome,
    $email,
    $senha,
    $ativo
]);

header("Location: index.php");

exit();