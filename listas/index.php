<?php

require_once "../bootstrap.php";

verificarLogin();

include "../includes/header.php";
include "../includes/menu.php";

$stmt = $pdo->prepare("
SELECT
    lc.*,
    COUNT(lci.id) AS total_itens
FROM listas_compra lc
LEFT JOIN listas_compra_itens lci
    ON lci.lista_id = lc.id
WHERE lc.usuario_id = ?
GROUP BY lc.id
ORDER BY lc.data_criacao DESC
");

$stmt->execute([
    $_SESSION["usuario"]["id"]
]);

$listas = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Listas de Compras</h2>

    <a href="nova.php" class="btn btn-success">

        <i class="bi bi-plus-circle"></i>

        Nova Lista

    </a>

</div>

<div class="card">

<div class="card-body">

<table class="table table-striped table-hover">

<thead>

<tr>

<th>Nome</th>

<th>Descrição</th>

<th>Itens</th>

<th>Criada em</th>

<th width="180">Ações</th>

</tr>

</thead>

<tbody>

<?php if(count($listas)==0){ ?>

<tr>

<td colspan="5" class="text-center">

Nenhuma lista cadastrada.

</td>

</tr>

<?php } ?>

<?php foreach($listas as $lista){ ?>

<tr>

<td>

<?= htmlspecialchars($lista["nome"]) ?>

</td>

<td>

<?= htmlspecialchars($lista["descricao"]) ?>

</td>

<td class="text-center">

<?= $lista["total_itens"] ?>

</td>

<td>

<?= date("d/m/Y H:i",strtotime($lista["data_criacao"])) ?>

</td>

<td>

<a
href="visualizar.php?id=<?= $lista["id"] ?>"
class="btn btn-primary btn-sm">

<i class="bi bi-eye"></i>

</a>

<a
href="excluir.php?id=<?= $lista["id"] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Excluir esta lista?')">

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