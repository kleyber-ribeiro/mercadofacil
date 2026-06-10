<?php
/*
|--------------------------------------------------------------------------
| Header do Sistema
|--------------------------------------------------------------------------
*/

if (!defined('BASE_URL')) {
    require_once __DIR__ . "/../bootstrap.php";
}

verificarLogin();
?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= SISTEMA ?></title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">

    <link
        href="<?= BASE_URL ?>assets/css/style.css"
        rel="stylesheet">

</head>

<body class="app-layout">

<nav class="navbar navbar-expand-lg navbar-dark bg-success">

    <div class="container-fluid">

        <a class="navbar-brand" href="<?= BASE_URL ?>dashboard.php">

            <i class="bi bi-cart4"></i>

            MercadoFácil

        </a>

        <div class="text-white">

            Bem-vindo,

            <strong><?= $_SESSION["usuario"]["nome"] ?></strong>

        </div>

    </div>

</nav>

<main class="app-main">

<div class="container-fluid app-container">

<div class="row app-row">

