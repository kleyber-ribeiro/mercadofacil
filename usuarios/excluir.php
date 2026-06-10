<?php

require_once "../bootstrap.php";

verificarLogin();

$id = (int)($_GET["id"] ?? 0);

/*
|--------------------------------------------------------------------------
| Não permite excluir o próprio usuário logado
|--------------------------------------------------------------------------
*/

if ($id == $_SESSION["usuario"]["id"]) {

    echo "<script>

        alert('Você não pode excluir o usuário atualmente logado.');

        window.location='index.php';

    </script>";

    exit();

}

/*
|--------------------------------------------------------------------------
| Exclui
|--------------------------------------------------------------------------
*/

$sql = "DELETE FROM usuarios WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

header("Location: index.php");

exit();