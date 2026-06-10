<?php

require_once "../bootstrap.php";

verificarLogin();

$id=(int)($_GET["id"] ?? 0);

/*
|--------------------------------------------------------------------------
| Exclui
|--------------------------------------------------------------------------
*/

$stmt=$pdo->prepare("DELETE FROM categorias WHERE id=?");

$stmt->execute([$id]);

header("Location:index.php");

exit();