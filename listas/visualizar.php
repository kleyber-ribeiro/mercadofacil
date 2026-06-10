<?php

require_once "../bootstrap.php";

verificarLogin();

$id = (int)($_GET["id"] ?? 0);

/*
|--------------------------------------------------------------------------
| Busca a lista
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
SELECT *
FROM listas_compra
WHERE id=?
AND usuario_id=?
");

$stmt->execute([
    $id,
    $_SESSION["usuario"]["id"]
]);

$lista = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$lista){

    header("Location:index.php");
    exit();

}

/*
|--------------------------------------------------------------------------
| Produtos da lista
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
SELECT

lci.id,
lci.quantidade,
lci.observacao,

p.nome,
p.marca,
p.unidade_medida

FROM listas_compra_itens lci

INNER JOIN produtos p
ON p.id=lci.produto_id

WHERE lci.lista_id=?

ORDER BY p.nome
");

$stmt->execute([$id]);

$itens = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "../includes/header.php";
include "../includes/menu.php";

?>

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2>

<?= htmlspecialchars($lista["nome"]) ?>

</h2>

<small class="text-muted">

<?= htmlspecialchars($lista["descricao"]) ?>

</small>

</div>

<div>

<a
href="adicionar_item.php?lista=<?= $id ?>"
class="btn btn-success">

<i class="bi bi-plus-circle"></i>

Adicionar Produto

</a>

</div>

</div>

<div class="card">

<div class="card-body">

<table class="table table-striped table-hover">

<thead>

<tr>

<th>Produto</th>

<th>Marca</th>

<th>Unidade</th>

<th>Quantidade</th>

<th>Observação</th>

<th width="120">

Ações

</th>

</tr>

</thead>

<tbody>

<?php if(count($itens)==0){ ?>

<tr>

<td colspan="6" class="text-center">

Nenhum produto nesta lista.

</td>

</tr>

<?php } ?>

<?php foreach($itens as $item){ ?>

<tr>

<td>

<?= htmlspecialchars($item["nome"]) ?>

</td>

<td>

<?= htmlspecialchars($item["marca"]) ?>

</td>

<td>

<?= htmlspecialchars($item["unidade_medida"]) ?>

</td>

<td class="text-center">

<?= number_format($item["quantidade"],2,",",".") ?>

</td>

<td>

<?= htmlspecialchars($item["observacao"]) ?>

</td>

<td>

<a
href="remover_item.php?id=<?= $item["id"] ?>&lista=<?= $id ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Remover este produto da lista?')">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<div class="mt-3">

<a
href="calcular.php?lista=<?= $id ?>"
class="btn btn-primary">

<i class="bi bi-calculator"></i>

Calcular Melhor Mercado

</a>

<a
href="index.php"
class="btn btn-secondary">

Voltar

</a>

</div>

<?php

include "../includes/footer.php";