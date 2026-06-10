<?php

require_once "../bootstrap.php";

verificarLogin();

$produtos = $pdo->query("
SELECT id,nome
FROM produtos
WHERE ativo=1
ORDER BY nome
")->fetchAll(PDO::FETCH_ASSOC);

$supermercados = $pdo->query("
SELECT id,nome
FROM supermercados
WHERE ativo=1
ORDER BY nome
")->fetchAll(PDO::FETCH_ASSOC);

include "../includes/header.php";
include "../includes/menu.php";

?>

<h2 class="mb-4">

Nova Pesquisa de Preço

</h2>

<div class="card">

<div class="card-body">

<form action="salvar.php" method="POST">

<div class="mb-3">

<label>

Produto

</label>

<select
name="produto_id"
class="form-select"
required>

<option value="">

Selecione...

</option>

<?php foreach($produtos as $produto){ ?>

<option value="<?= $produto["id"] ?>">

<?= htmlspecialchars($produto["nome"]) ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>

Supermercado

</label>

<select
name="supermercado_id"
class="form-select"
required>

<option value="">

Selecione...

</option>

<?php foreach($supermercados as $mercado){ ?>

<option value="<?= $mercado["id"] ?>">

<?= htmlspecialchars($mercado["nome"]) ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>

Preço

</label>

<input
type="number"
step="0.01"
min="0"
name="preco"
class="form-control"
required>

</div>

<div class="mb-3">

<label>

Observação

</label>

<input
type="text"
name="observacao"
class="form-control">

</div>

<button class="btn btn-success">

Salvar

</button>

<a
href="index.php"
class="btn btn-secondary">

Cancelar

</a>

</form>

</div>

</div>

<?php

include "../includes/footer.php";

?>