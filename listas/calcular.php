<?php

require_once "../bootstrap.php";

verificarLogin();

$lista_id = (int)($_GET["lista"] ?? 0);

/*
|--------------------------------------------------------------------------
| Busca a lista
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
SELECT *
FROM listas_compra
WHERE id=?
AND usuario_id=?
");

$stmt->execute([
    $lista_id,
    $_SESSION["usuario"]["id"]
]);

$lista = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$lista){
    header("Location:index.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| Itens da lista
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
SELECT

lci.produto_id,
lci.quantidade,
p.nome

FROM listas_compra_itens lci

INNER JOIN produtos p
ON p.id=lci.produto_id

WHERE lci.lista_id=?

ORDER BY p.nome
");

$stmt->execute([$lista_id]);

$itens = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

$resultados=[];

foreach($supermercados as $mercado){

    $total=0;
    $detalhes=[];
    $completo=true;

    foreach($itens as $item){

        $stmtPreco=$pdo->prepare("
        SELECT preco

        FROM precos

        WHERE produto_id=?
        AND supermercado_id=?

        ORDER BY data_coleta DESC

        LIMIT 1
        ");

        $stmtPreco->execute([
            $item["produto_id"],
            $mercado["id"]
        ]);

        $preco=$stmtPreco->fetch(PDO::FETCH_ASSOC);

        if(!$preco){

            $completo=false;
            break;

        }

        $subtotal=$item["quantidade"]*$preco["preco"];

        $total+=$subtotal;

        $detalhes[]=[
            "produto"=>$item["nome"],
            "quantidade"=>$item["quantidade"],
            "preco"=>$preco["preco"],
            "subtotal"=>$subtotal
        ];

    }

    if($completo){

        $resultados[]=[

            "mercado"=>$mercado["nome"],
            "total"=>$total,
            "itens"=>$detalhes

        ];

    }

}

usort($resultados,function($a,$b){

    return $a["total"]<=>$b["total"];

});

include "../includes/header.php";
include "../includes/menu.php";

?>

<h2 class="mb-4">

Resultado da Lista

</h2>

<h5 class="mb-4">

<?= htmlspecialchars($lista["nome"]) ?>

</h5>

<?php

if(count($resultados)==0){

?>

<div class="alert alert-warning">

Nenhum supermercado possui preços para todos os itens da lista.

</div>

<?php

}else{

foreach($resultados as $indice=>$resultado){

?>

<div class="card mb-4">

<div class="card-header <?= $indice==0 ? 'bg-success text-white':'' ?>">

<?php

if($indice==0){

echo "🏆 ";

}

?>

<?= htmlspecialchars($resultado["mercado"]) ?>

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>Produto</th>

<th>Qtd.</th>

<th>Preço</th>

<th>Subtotal</th>

</tr>

</thead>

<tbody>

<?php

foreach($resultado["itens"] as $item){

?>

<tr>

<td><?= htmlspecialchars($item["produto"]) ?></td>

<td><?= $item["quantidade"] ?></td>

<td>R$ <?= number_format($item["preco"],2,",",".") ?></td>

<td>R$ <?= number_format($item["subtotal"],2,",",".") ?></td>

</tr>

<?php

}

?>

<tr class="table-success">

<td colspan="3">

<strong>Total</strong>

</td>

<td>

<strong>

R$ <?= number_format($resultado["total"],2,",",".") ?>

</strong>

</td>

</tr>

</tbody>

</table>

</div>

</div>

<?php

}

}

?>

<a
href="visualizar.php?id=<?= $lista_id ?>"
class="btn btn-secondary">

Voltar

</a>

<?php

include "../includes/footer.php";