<?php

require_once "../bootstrap.php";

verificarLogin();

include "../includes/header.php";
include "../includes/menu.php";

$pesquisa = trim($_GET["pesquisa"] ?? "");

/*
|--------------------------------------------------------------------------
| Busca supermercados ativos
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
SELECT id,nome
FROM supermercados
WHERE ativo=1
ORDER BY nome
");

$supermercados = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Busca produtos ativos
|--------------------------------------------------------------------------
*/

if ($pesquisa != "") {

    $sql = "
        SELECT
            p.id,
            p.nome,
            c.nome AS categoria
        FROM produtos p
        INNER JOIN categorias c
            ON c.id = p.categoria_id
        WHERE p.ativo = 1
          AND (
              p.nome LIKE ?
           OR c.nome LIKE ?
          )
        ORDER BY c.nome, p.nome
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "%{$pesquisa}%",
        "%{$pesquisa}%"
    ]);

} else {

    $stmt = $pdo->query("
        SELECT
            p.id,
            p.nome,
            c.nome AS categoria
        FROM produtos p
        INNER JOIN categorias c
            ON c.id = p.categoria_id
        WHERE p.ativo = 1
        ORDER BY c.nome, p.nome
    ");

}

$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<h2 class="mb-4">

Comparador de Preços

</h2>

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

<div class="card-body table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-success">

<tr>

<th>Categoria</th>

<th>Produto</th>

<?php foreach($supermercados as $mercado){ ?>

<th class="text-center">

<?= htmlspecialchars($mercado["nome"]) ?>

</th>

<?php } ?>

<th class="text-center">

Melhor Preço

</th>

</tr>

</thead>

<tbody>

<?php if (count($produtos) == 0) { ?>

<tr>

    <td
        colspan="<?= 3 + count($supermercados) ?>"
        class="text-center">

        Nenhum produto encontrado.

    </td>

</tr>

<?php } ?>

<?php

foreach($produtos as $produto){

$menorPreco = null;
$melhorMercado = "";

?>

<tr>

<td>

<?= htmlspecialchars($produto["categoria"]) ?>

</td>

<td>

<?= htmlspecialchars($produto["nome"]) ?>

</td>

<?php

foreach($supermercados as $mercado){

$stmtPreco = $pdo->prepare("
SELECT preco
FROM precos
WHERE produto_id=?
AND supermercado_id=?
ORDER BY data_coleta DESC
LIMIT 1
");

$stmtPreco->execute([
    $produto["id"],
    $mercado["id"]
]);

$registro = $stmtPreco->fetch(PDO::FETCH_ASSOC);

if($registro){

$preco = $registro["preco"];

if($menorPreco===null || $preco<$menorPreco){

$menorPreco = $preco;
$melhorMercado = $mercado["nome"];

}

?>

<td class="text-end">

R$ <?= number_format($preco,2,",",".") ?>

</td>

<?php

}else{

?>

<td class="text-center text-muted">

--

</td>

<?php

}

}

?>

<td>

<?php

if($menorPreco!==null){

?>

<strong>

<?= htmlspecialchars($melhorMercado) ?>

</strong>

<br>

<span class="text-success">

R$ <?= number_format($menorPreco,2,",",".") ?>

</span>

<?php

}else{

echo "--";

}

?>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

<?php

include "../includes/footer.php";

?>