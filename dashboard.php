<?php

require_once "bootstrap.php";

verificarLogin();

include "includes/header.php";
include "includes/menu.php";

/*
|--------------------------------------------------------------------------
| Totais
|--------------------------------------------------------------------------
*/

$totalUsuarios = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();

$totalCategorias = $pdo->query("SELECT COUNT(*) FROM categorias")->fetchColumn();

$totalProdutos = $pdo->query("SELECT COUNT(*) FROM produtos")->fetchColumn();

$totalSupermercados = $pdo->query("SELECT COUNT(*) FROM supermercados")->fetchColumn();

?>

<h2 class="mb-4">

    Dashboard

</h2>

<div class="row">

    <div class="col-md-3">

        <div class="card card-dashboard">

            <div class="card-body">

                <h5>Usuários</h5>

                <h2><?= $totalUsuarios ?></h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card card-dashboard">

            <div class="card-body">

                <h5>Categorias</h5>

                <h2><?= $totalCategorias ?></h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card card-dashboard">

            <div class="card-body">

                <h5>Produtos</h5>

                <h2><?= $totalProdutos ?></h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card card-dashboard">

            <div class="card-body">

                <h5>Supermercados</h5>

                <h2><?= $totalSupermercados ?></h2>

            </div>

        </div>

    </div>

</div>

<div class="card mt-4">

    <div class="card-body">

        <h4>

            Bem-vindo ao MercadoFácil

        </h4>

        <p>

            Utilize o menu lateral para cadastrar usuários,
            categorias, supermercados, produtos e registrar
            preços dos produtos.

        </p>

    </div>

</div>

<?php

include "includes/footer.php";

?>