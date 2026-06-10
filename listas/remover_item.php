<?php

require_once "../bootstrap.php";

verificarLogin();

$id = (int)($_GET["id"] ?? 0);
$lista = (int)($_GET["lista"] ?? 0);

$stmt = $pdo->prepare("
DELETE FROM listas_compra_itens
WHERE id=?
");

$stmt->execute([$id]);

header("Location: visualizar.php?id=".$lista);
exit();