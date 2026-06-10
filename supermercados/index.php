<?php

require_once "../bootstrap.php";

verificarLogin();

include "../includes/header.php";
include "../includes/menu.php";

$pesquisa = trim($_GET["pesquisa"] ?? "");

if ($pesquisa != "") {

    $sql = "
        SELECT *
        FROM supermercados
        WHERE nome LIKE ?
           OR cidade LIKE ?
        ORDER BY nome
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "%{$pesquisa}%",
        "%{$pesquisa}%"
    ]);

} else {

    $stmt = $pdo->query("
        SELECT *
        FROM supermercados
        ORDER BY nome
    ");

}

$supermercados = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Supermercados</h2>

    <a href="novo.php" class="btn btn-success">

        <i class="bi bi-shop"></i>

        Novo Supermercado

    </a>

</div>

<form method="GET" class="row mb-4">

    <div class="col-md-10">

        <input
            type="text"
            name="pesquisa"
            class="form-control"
            placeholder="Pesquisar por nome ou cidade..."
            value="<?= htmlspecialchars($pesquisa) ?>">

    </div>

    <div class="col-md-2 d-grid">

        <button class="btn btn-primary">

            Pesquisar

        </button>

    </div>

</form>

<div class="card">

<div class="card-body">

<table class="table table-striped table-hover">

<thead>

<tr>

<th>ID</th>

<th>Nome</th>

<th>Cidade</th>

<th>Telefone</th>

<th>Status</th>

<th class="text-center" width="140">

Ações

</th>

</tr>

</thead>

<tbody>

<?php if(count($supermercados)==0){ ?>

<tr>

<td colspan="6" class="text-center">

Nenhum supermercado encontrado.

</td>

</tr>

<?php } ?>

<?php foreach($supermercados as $mercado){ ?>

<tr>

<td><?= $mercado["id"] ?></td>

<td><?= htmlspecialchars($mercado["nome"]) ?></td>

<td><?= htmlspecialchars($mercado["cidade"]) ?></td>

<td><?= htmlspecialchars($mercado["telefone"]) ?></td>

<td>

<?php if($mercado["ativo"]){ ?>

<span class="badge bg-success">

Ativo

</span>

<?php } else { ?>

<span class="badge bg-danger">

Inativo

</span>

<?php } ?>

</td>

<td class="text-center">

<a
href="editar.php?id=<?= $mercado["id"] ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

</a>

<a
href="excluir.php?id=<?= $mercado["id"] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Deseja excluir este supermercado?')">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<?php

include "../includes/footer.php";

?>