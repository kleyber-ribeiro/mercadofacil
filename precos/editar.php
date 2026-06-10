<?php

require_once "../bootstrap.php";

verificarLogin();

$id = (int)($_GET["id"] ?? 0);

$stmt = $pdo->prepare("
SELECT *
FROM precos
WHERE id=?
");

$stmt->execute([$id]);

$registro = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$registro){

    header("Location:index.php");
    exit();

}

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

Editar Pesquisa de Preço

</h2>

<div class="card">

<div class="card-body">

<form action="atualizar.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $registro["id"] ?>">

<div class="mb-3">

<label>Produto</label>

<select
name="produto_id"
class="form-select"
required>

<?php foreach($produtos as $produto){ ?>

<option
value="<?= $produto["id"] ?>"
<?= $produto["id"]==$registro["produto_id"]?"selected":"" ?>>

<?= htmlspecialchars($produto["nome"]) ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Supermercado</label>

<select
name="supermercado_id"
class="form-select"
required>

<?php foreach($supermercados as $mercado){ ?>

<option
value="<?= $mercado["id"] ?>"
<?= $mercado["id"]==$registro["supermercado_id"]?"selected":"" ?>>

<?= htmlspecialchars($mercado["nome"]) ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Preço</label>

<input
type="number"
step="0.01"
min="0"
name="preco"
class="form-control"
value="<?= $registro["preco"] ?>"
required>

</div>

<div class="mb-3">

<label>Observação</label>

<input
type="text"
name="observacao"
class="form-control"
value="<?= htmlspecialchars($registro["observacao"]) ?>">

</div>

<button class="btn btn-success">

Salvar Alterações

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