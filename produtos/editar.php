<?php

require_once "../bootstrap.php";

verificarLogin();

$id = (int)($_GET["id"] ?? 0);

/*
|--------------------------------------------------------------------------
| Busca o produto
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
SELECT *
FROM produtos
WHERE id=?
");

$stmt->execute([$id]);

$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {

    header("Location:index.php");
    exit();

}

/*
|--------------------------------------------------------------------------
| Busca categorias
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
SELECT id,nome
FROM categorias
WHERE ativo=1
ORDER BY nome
");

$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "../includes/header.php";
include "../includes/menu.php";

$unidades = [
    "un" => "Unidade (un)",
    "kg" => "Quilograma (kg)",
    "g"  => "Grama (g)",
    "L"  => "Litro (L)",
    "mL" => "Mililitro (mL)",
    "pct" => "Pacote (pct)",
    "cx" => "Caixa (cx)",
    "garrafa" => "Garrafa",
    "lata" => "Lata"
];

?>

<h2 class="mb-4">

Editar Produto

</h2>

<div class="card">

<div class="card-body">

<form action="atualizar.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $produto["id"] ?>">

<div class="mb-3">

<label>Categoria</label>

<select
name="categoria_id"
class="form-select"
required>

<?php foreach($categorias as $categoria){ ?>

<option
value="<?= $categoria["id"] ?>"
<?= $categoria["id"] == $produto["categoria_id"] ? "selected" : "" ?>>

<?= htmlspecialchars($categoria["nome"]) ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Nome</label>

<input
type="text"
name="nome"
class="form-control"
value="<?= htmlspecialchars($produto["nome"]) ?>"
required>

</div>

<div class="mb-3">

<label>Marca</label>

<input
type="text"
name="marca"
class="form-control"
value="<?= htmlspecialchars($produto["marca"]) ?>">

</div>

<div class="mb-3">

<label>Unidade de Medida</label>

<select
name="unidade_medida"
class="form-select"
required>

<?php foreach($unidades as $valor => $texto){ ?>

<option
value="<?= $valor ?>"
<?= $produto["unidade_medida"] == $valor ? "selected" : "" ?>>

<?= $texto ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Código de Barras</label>

<input
type="text"
name="codigo_barras"
class="form-control"
value="<?= htmlspecialchars($produto["codigo_barras"]) ?>">

</div>

<div class="mb-3">

<label>Descrição</label>

<textarea
name="descricao"
class="form-control"
rows="3"><?= htmlspecialchars($produto["descricao"]) ?></textarea>

</div>

<div class="mb-3">

<label>Situação</label>

<select
name="ativo"
class="form-select">

<option value="1" <?= $produto["ativo"] ? "selected" : "" ?>>
Ativo
</option>

<option value="0" <?= !$produto["ativo"] ? "selected" : "" ?>>
Inativo
</option>

</select>

</div>

<button class="btn btn-success">

Salvar Alterações

</button>

<a href="index.php" class="btn btn-secondary">

Cancelar

</a>

</form>

</div>

</div>

<?php

include "../includes/footer.php";