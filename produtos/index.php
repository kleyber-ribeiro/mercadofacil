<?php

require_once "../bootstrap.php";

verificarLogin();

include "../includes/header.php";
include "../includes/menu.php";

$pesquisa = trim($_GET["pesquisa"] ?? "");

if ($pesquisa != "") {

    $sql = "
        SELECT
            p.*,
            c.nome AS categoria
        FROM produtos p
        INNER JOIN categorias c
            ON c.id = p.categoria_id
        WHERE p.nome LIKE ?
           OR p.marca LIKE ?
           OR c.nome LIKE ?
        ORDER BY p.nome
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "%{$pesquisa}%",
        "%{$pesquisa}%",
        "%{$pesquisa}%"
    ]);

} else {

    $stmt = $pdo->query("
        SELECT
            p.*,
            c.nome AS categoria
        FROM produtos p
        INNER JOIN categorias c
            ON c.id = p.categoria_id
        ORDER BY p.nome
    ");

}

$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Produtos</h2>

    <a href="novo.php" class="btn btn-success">

        <i class="bi bi-plus-circle"></i>

        Novo Produto

    </a>

</div>

<form method="GET" class="row mb-4">

    <div class="col-md-10">

        <input
            type="text"
            name="pesquisa"
            class="form-control"
            placeholder="Pesquisar produto..."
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

<th>Produto</th>

<th>Categoria</th>

<th>Marca</th>

<th>Unidade</th>

<th>Status</th>

<th width="140" class="text-center">

Ações

</th>

</tr>

</thead>

<tbody>

<?php if(count($produtos)==0){ ?>

<tr>

<td colspan="7" class="text-center">

Nenhum produto encontrado.

</td>

</tr>

<?php } ?>

<?php foreach($produtos as $produto){ ?>

<tr>

<td><?= $produto["id"] ?></td>

<td><?= htmlspecialchars($produto["nome"]) ?></td>

<td><?= htmlspecialchars($produto["categoria"]) ?></td>

<td><?= htmlspecialchars($produto["marca"]) ?></td>

<td><?= htmlspecialchars($produto["unidade_medida"]) ?></td>

<td>

<?php if($produto["ativo"]){ ?>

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
href="editar.php?id=<?= $produto["id"] ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

</a>

<a
href="excluir.php?id=<?= $produto["id"] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Deseja excluir este produto?')">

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