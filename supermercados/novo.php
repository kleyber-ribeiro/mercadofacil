<?php

require_once "../bootstrap.php";

verificarLogin();

include "../includes/header.php";
include "../includes/menu.php";

?>

<h2 class="mb-4">

Novo Supermercado

</h2>

<div class="card">

<div class="card-body">

<form action="salvar.php" method="POST">

<div class="mb-3">

<label class="form-label">

Nome

</label>

<input
type="text"
name="nome"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Cidade

</label>

<input
type="text"
name="cidade"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Endereço

</label>

<input
type="text"
name="endereco"
class="form-control">

</div>

<div class="mb-3">

<label class="form-label">

Telefone

</label>

<input
type="text"
name="telefone"
class="form-control">

</div>

<div class="mb-3">

<label class="form-label">

Situação

</label>

<select
name="ativo"
class="form-select">

<option value="1">

Ativo

</option>

<option value="0">

Inativo

</option>

</select>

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