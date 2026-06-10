<?php

/*
|--------------------------------------------------------------------------
| MercadoFácil
|--------------------------------------------------------------------------
| Processa o Login
|--------------------------------------------------------------------------
*/

require_once("../bootstrap.php");

$email = trim($_POST["email"]);
$senha = trim($_POST["senha"]);

$sql = "
SELECT *
FROM usuarios
WHERE email = ?
AND senha = ?
AND ativo = 1
LIMIT 1
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $email,
    $senha
]);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if($usuario){

    $_SESSION["usuario"] = [

        "id" => $usuario["id"],
        "nome" => $usuario["nome"],
        "email" => $usuario["email"],
        "foto" => $usuario["foto"]

    ];

    header("Location: ".BASE_URL."dashboard.php");
    exit();

}

header("Location: ".BASE_URL."login.php?erro=1");
exit();

?>