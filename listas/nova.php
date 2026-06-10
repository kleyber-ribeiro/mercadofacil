<?php

require_once "../bootstrap.php";

verificarLogin();

include "../includes/header.php";
include "../includes/menu.php";

?>

<h2 class="mb-4">

Nova Lista de Compras

</h2>

<div class="card">

<div class="card-body">

<form action="salvar.php" method="POST">

<div class="mb-3">

<label class="form-label">

Nome da Lista

</label>

<input
type="text"
name="nome"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Descrição

</label>

<input
type="text"
name="descricao"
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