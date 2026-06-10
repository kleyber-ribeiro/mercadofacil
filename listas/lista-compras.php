<?php

require_once "../bootstrap.php";

verificarLogin();

include "../includes/header.php";
include "../includes/menu.php";

/*
|--------------------------------------------------------------------------
| Produtos
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
SELECT id,nome
FROM produtos
WHERE ativo=1
ORDER BY nome
");

$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Supermercados
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
SELECT id,nome
FROM supermercados
WHERE ativo=1
ORDER BY nome
");

$supermercados = $stmt->fetchAll(PDO::FETCH_ASSOC);

$resultado=[];

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $selecionados=$_POST["produtos"] ?? [];

    foreach($supermercados as $mercado){

        $total=0;
        $completo=true;

        foreach($selecionados as $produto){

            $stmtPreco=$pdo->prepare("
            SELECT preco
            FROM precos
            WHERE produto_id=?
            AND supermercado_id=?
            ORDER BY data_coleta DESC
            LIMIT 1
            ");

            $stmtPreco->execute([
                $produto,
                $mercado["id"]
            ]);

            $registro=$stmtPreco->fetch(PDO::FETCH_ASSOC);

            if($registro){

                $total+=$registro["preco"];

            }else{

                $completo=false;
                break;

            }

        }

        if($completo){

            $resultado[]=[
                "mercado"=>$mercado["nome"],
                "total"=>$total
            ];

        }

    }

    usort($resultado,function($a,$b){

        return $a["total"]<=>$b["total"];

    });

}

?>

<h2 class="mb-4">

Lista Inteligente de Compras

</h2>

<form method="POST">

<div class="card">

<div class="card-body">

<div class="row">

<?php foreach($produtos as $produto){ ?>

<div class="col-md-4">

<div class="form-check mb-2">

<input
class="form-check-input"
type="checkbox"
name="produtos[]"
value="<?= $produto["id"] ?>"
id="p<?= $produto["id"] ?>">

<label
class="form-check-label"
for="p<?= $produto["id"] ?>">

<?= htmlspecialchars($produto["nome"]) ?>

</label>

</div>

</div>

<?php } ?>

</div>

<hr>

<button class="btn btn-success">

Calcular Melhor Mercado

</button>

</div>

</div>

</form>

<?php if(count($resultado)>0){ ?>

<div class="card mt-4">

<div class="card-header">

Resultado

</div>

<div class="card-body">

<table class="table table-striped">

<thead>

<tr>

<th>Supermercado</th>

<th>Total</th>

</tr>

</thead>

<tbody>

<?php foreach($resultado as $i=>$item){ ?>

<tr <?= $i==0 ? 'class="table-success"' : '' ?>>

<td>

<?= htmlspecialchars($item["mercado"]) ?>

<?= $i==0 ? " ⭐" : "" ?>

</td>

<td>

<strong>

R$ <?= number_format($item["total"],2,",",".") ?>

</strong>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<?php } ?>

<?php

include "../includes/footer.php";