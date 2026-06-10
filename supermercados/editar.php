<?php

require_once "../bootstrap.php";

verificarLogin();

$id = (int)($_GET["id"] ?? 0);

$stmt = $pdo->prepare("
    SELECT *
    FROM supermercados
    WHERE id = ?
");

$stmt->execute([$id]);

$mercado = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mercado) {

    header("Location:index.php");
    exit();

}

include "../includes/header.php";
include "../includes/menu.php";
?>

<h2 class="mb-4">Editar Supermercado</h2>

<div class="card">

<div class="card-body">

<form action="atualizar.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $mercado["id"] ?>">

<div class="mb-3">

<label>Nome</label>

<input
type="text"
name="nome"
class="form-control"
value="<?= htmlspecialchars($mercado["nome"]) ?>"
required>

</div>

<div class="mb-3">

<label>Cidade</label>

<input
type="text"
name="cidade"
class="form-control"
value="<?= htmlspecialchars($mercado["cidade"]) ?>"
required>

</div>

<div class="mb-3">

<label>Endereço</label>

<input
type="text"
name="endereco"
class="form-control"
value="<?= htmlspecialchars($mercado["endereco"]) ?>">

</div>

<div class="mb-3">

<label>Telefone</label>

<input
type="text"
name="telefone"
class="form-control"
value="<?= htmlspecialchars($mercado["telefone"]) ?>">

</div>

<div class="mb-3">

<label>Situação</label>

<select
name="ativo"
class="form-select">

<option
value="1"
<?= $mercado["ativo"] ? "selected" : "" ?>>

Ativo

</option>

<option
value="0"
<?= !$mercado["ativo"] ? "selected" : "" ?>>

Inativo

</option>

</select>

</div>

<button class="btn btn-success">

Salvar Alterações

</button>

<a href="index.php"
class="btn btn-secondary">

Cancelar

</a>

</form>

</div>

</div>

<?php

include "../includes/footer.php";