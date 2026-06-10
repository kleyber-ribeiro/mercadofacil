<?php

require_once "../bootstrap.php";

verificarLogin();

$id = (int)($_GET["id"] ?? 0);

$stmt = $pdo->prepare("
DELETE FROM supermercados
WHERE id=?
");

$stmt->execute([$id]);

header("Location:index.php");
exit();