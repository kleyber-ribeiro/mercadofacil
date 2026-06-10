<?php

require_once "../bootstrap.php";

verificarLogin();

include "../includes/header.php";
include "../includes/menu.php";

$sql = "

SELECT

p.id,

pr.nome AS produto,

s.nome AS supermercado,

u.nome AS usuario,

p.preco,

p.data_coleta,

p.observacao

FROM precos p

INNER JOIN produtos pr
ON pr.id = p.produto_id

INNER JOIN supermercados s
ON s.id = p.supermercado_id

INNER JOIN usuarios u
ON u.id = p.usuario_id

ORDER BY p.data_coleta DESC

";

$stmt = $pdo->query($sql);

$precos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>Pesquisa de Preços</h2>

<a href="novo.php" class="btn btn-success">

<i class="bi bi-plus-circle"></i>

Nova Pesquisa

</a>

</div>

<div class="card">

<div class="card-body">

<table class="table table-striped table-hover">

<thead>

<tr>

<th>Produto</th>

<th>Supermercado</th>

<th>Preço</th>

<th>Data</th>

<th>Usuário</th>

<th width="140">

Ações

</th>

</tr>

</thead>

<tbody>

<?php if(count($precos)==0){ ?>

<tr>

<td colspan="6" class="text-center">

Nenhuma pesquisa cadastrada.

</td>

</tr>

<?php } ?>

<?php foreach($precos as $preco){ ?>

<tr>

<td><?= htmlspecialchars($preco["produto"]) ?></td>

<td><?= htmlspecialchars($preco["supermercado"]) ?></td>

<td>

R$

<?= number_format($preco["preco"],2,",",".") ?>

</td>

<td>

<?= date("d/m/Y H:i",strtotime($preco["data_coleta"])) ?>

</td>

<td>

<?= htmlspecialchars($preco["usuario"]) ?>

</td>

<td>

<a
href="editar.php?id=<?= $preco["id"] ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

</a>

<a
href="excluir.php?id=<?= $preco["id"] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Excluir este preço?')">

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