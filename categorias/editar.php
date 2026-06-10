<?php

require_once "../bootstrap.php";

verificarLogin();

$id = (int)($_GET["id"] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM categorias WHERE id=?");
$stmt->execute([$id]);

$categoria = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$categoria){

    header("Location: index.php");
    exit();

}

include "../includes/header.php";
include "../includes/menu.php";

?>

<h2 class="mb-4">

Editar Categoria

</h2>

<div class="card">

<div class="card-body">

<form action="atualizar.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $categoria["id"] ?>">

<div class="mb-3">

<label class="form-label">

Nome

</label>

<input
type="text"
name="nome"
class="form-control"
value="<?= htmlspecialchars($categoria["nome"]) ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Situação

</label>

<select
name="ativo"
class="form-select">

<option
value="1"
<?= $categoria["ativo"] ? "selected" : "" ?>>

Ativa

</option>

<option
value="0"
<?= !$categoria["ativo"] ? "selected" : "" ?>>

Inativa

</option>

</select>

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

?>