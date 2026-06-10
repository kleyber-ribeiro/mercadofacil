<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/config/config.php";
require_once __DIR__ . "/config/database.php";

function verificarLogin()
{
    if (!isset($_SESSION["usuario"])) {
        header("Location: " . BASE_URL . "login.php");
        exit();
    }
}