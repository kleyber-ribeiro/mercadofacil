<?php

require_once "../bootstrap.php";

verificarLogin();

$nome      = trim($_POST["nome"] ?? "");
$cidade    = trim($_POST["cidade"] ?? "");
$endereco  = trim($_POST["endereco"] ?? "");
$telefone  = trim($_POST["telefone"] ?? "");
$ativo     = (int)($_POST["ativo"] ?? 1);

if ($nome == "" || $cidade == "") {

    header("Location: novo.php");
    exit();

}

$stmt = $pdo->prepare("
    SELECT id
    FROM supermercados
    WHERE nome = ?
");

$stmt->execute([$nome]);

if ($stmt->rowCount() > 0) {

    echo "<script>

        alert('Já existe um supermercado com este nome.');

        history.back();

    </script>";

    exit();

}

$stmt = $pdo->prepare("
    INSERT INTO supermercados
    (
        nome,
        cidade,
        endereco,
        telefone,
        ativo
    )
    VALUES
    (
        ?,?,?,?,?
    )
");

$stmt->execute([
    $nome,
    $cidade,
    $endereco,
    $telefone,
    $ativo
]);

header("Location:index.php");
exit();