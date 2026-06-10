<?php

require_once "../bootstrap.php";

verificarLogin();

$lista_id = (int)($_GET["lista"] ?? $_POST["lista"] ?? 0);

/*
|--------------------------------------------------------------------------
| Salvar
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $produto_id = (int)$_POST["produto_id"];
    $quantidade = (float)str_replace(",", ".", $_POST["quantidade"]);
    $observacao = trim($_POST["observacao"]);

    // Verifica se o produto já existe na lista
    $stmt = $pdo->prepare("
        SELECT id
        FROM listas_compra_itens
        WHERE lista_id=?
        AND produto_id=?
    ");

    $stmt->execute([
        $lista_id,
        $produto_id
    ]);

    if ($stmt->rowCount() > 0) {

        echo "<script>
            alert('Este produto já está na lista.');
            history.back();
        </script>";

        exit();

    }

    $stmt = $pdo->prepare("
        INSERT INTO listas_compra_itens
        (
            lista_id,
            produto_id,
            quantidade,
            observacao
        )
        VALUES
        (
            ?,?,?,?
        )
    ");

    $stmt->execute([
        $lista_id,
        $produto_id,
        $quantidade,
        $observacao
    ]);

    header("Location: visualizar.php?id=".$lista_id);
    exit();

}

/*
|--------------------------------------------------------------------------
| Produtos
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
SELECT
id,
nome,
marca
FROM produtos
WHERE ativo=1
ORDER BY nome
");

$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "../includes/header.php";
include "../includes/menu.php";

?>

<h2 class="mb-4">

Adicionar Produto

</h2>

<div class="card">

<div class="card-body">

<form method="POST">

<input
type="hidden"
name="lista"
value="<?= $lista_id ?>">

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

<?php

if($produto["marca"]!=""){

echo " - ".$produto["marca"];

}

?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>

Quantidade

</label>

<input
type="number"
step="1"
min="1"
value="1"
name="quantidade"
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

Adicionar

</button>

<a
href="visualizar.php?id=<?= $lista_id ?>"
class="btn btn-secondary">

Cancelar

</a>

</form>

</div>

</div>

<?php

include "../includes/footer.php";