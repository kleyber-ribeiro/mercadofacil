<?php
session_start();

if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MercadoFácil - Login</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- CSS do Projeto -->

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body class="bg-login">

<div class="container">

    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-5">

            <div class="card shadow-lg border-0">

                <div class="card-body p-5">

                    <div class="text-center mb-4">

                        <h1 class="logo">

                            Mercado<span>Fácil</span>

                        </h1>

                        <p class="text-muted">

                            Compare preços. Economize mais.

                        </p>

                    </div>

                    <?php

                    if(isset($_GET["erro"])){

                        echo '<div class="alert alert-danger">

                                Usuário ou senha inválidos.

                              </div>';

                    }

                    ?>

                    <form action="auth/login_action.php" method="POST">

                        <div class="mb-3">

                            <label class="form-label">

                                E-mail

                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                required
                                autofocus>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">

                                Senha

                            </label>

                            <input
                                type="password"
                                name="senha"
                                class="form-control"
                                required>

                        </div>

                        <div class="d-grid">

                            <button class="btn btn-success btn-lg">

                                <i class="bi bi-box-arrow-in-right"></i>

                                Entrar

                            </button>

                        </div>

                    </form>

                </div>

            </div>

            <p class="text-center text-white mt-3">

                Engenharia de Software • Projeto Acadêmico

            </p>

        </div>

    </div>

</div>

</body>

</html>