<?php

require_once "../bootstrap.php";

verificarLogin();

$stmt = $pdo->query("
SELECT id,nome
FROM categorias
WHERE ativo=1
ORDER BY nome
");

$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "../includes/header.php";
include "../includes/menu.php";

?>

<h2 class="mb-4">

Novo Produto

</h2>

<div class="card">

<div class="card-body">

<form action="salvar.php" method="POST">

<div class="mb-3">

<label class="form-label">

Categoria

</label>

<select
name="categoria_id"
class="form-select"
required>

<option value="">

Selecione...

</option>

<?php foreach($categorias as $categoria){ ?>

<option value="<?= $categoria["id"] ?>">

<?= htmlspecialchars($categoria["nome"]) ?>

</option>

<?php } ?>

</select>

</div>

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

Marca

</label>

<input
type="text"
name="marca"
class="form-control">

</div>

<div class="mb-3">

    <label class="form-label">

        Unidade de Medida

    </label>

    <select
        name="unidade_medida"
        class="form-select"
        required>

        <option value="">Selecione...</option>

        <option value="un">Unidade (un)</option>
        <option value="kg">Quilograma (kg)</option>
        <option value="g">Grama (g)</option>
        <option value="L">Litro (L)</option>
        <option value="mL">Mililitro (mL)</option>
        <option value="pct">Pacote (pct)</option>
        <option value="cx">Caixa (cx)</option>
        <option value="garrafa">Garrafa</option>
        <option value="lata">Lata</option>

    </select>

</div>

<div class="mb-3">

<label class="form-label">

Código de Barras

</label>

<input
type="text"
name="codigo_barras"
class="form-control">

</div>

<div class="mb-3">

<label class="form-label">

Descrição

</label>

<textarea
name="descricao"
class="form-control"
rows="3"></textarea>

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