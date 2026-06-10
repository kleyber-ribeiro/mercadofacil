<?php

require_once "../bootstrap.php";

verificarLogin();

include "../includes/header.php";
include "../includes/menu.php";

$pesquisa = trim($_GET["pesquisa"] ?? "");

if ($pesquisa != "") {

    $sql = "
        SELECT *
        FROM categorias
        WHERE nome LIKE ?
        ORDER BY nome
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(["%{$pesquisa}%"]);

} else {

    $stmt = $pdo->query("
        SELECT *
        FROM categorias
        ORDER BY nome
    ");

}

$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Categorias</h2>

    <a href="novo.php" class="btn btn-success">

        <i class="bi bi-plus-circle"></i>

        Nova Categoria

    </a>

</div>

<form method="GET" class="row mb-4">

    <div class="col-md-10">

        <input
            type="text"
            name="pesquisa"
            class="form-control"
            placeholder="Pesquisar categoria..."
            value="<?= htmlspecialchars($pesquisa) ?>">

    </div>

    <div class="col-md-2 d-grid">

        <button class="btn btn-primary">

            Pesquisar

        </button>

    </div>

</form>

<div class="card">

    <div class="card-body">

        <table class="table table-striped table-hover">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Categoria</th>

                    <th>Status</th>

                    <th class="text-center" width="140">

                        Ações

                    </th>

                </tr>

            </thead>

            <tbody>

            <?php if(count($categorias)==0){ ?>

                <tr>

                    <td colspan="4" class="text-center">

                        Nenhuma categoria encontrada.

                    </td>

                </tr>

            <?php } ?>

            <?php foreach($categorias as $categoria){ ?>

                <tr>

                    <td><?= $categoria["id"] ?></td>

                    <td><?= htmlspecialchars($categoria["nome"]) ?></td>

                    <td>

                        <?php if($categoria["ativo"]){ ?>

                            <span class="badge bg-success">

                                Ativa

                            </span>

                        <?php } else { ?>

                            <span class="badge bg-danger">

                                Inativa

                            </span>

                        <?php } ?>

                    </td>

                    <td class="text-center">

                        <a
                            href="editar.php?id=<?= $categoria["id"] ?>"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <a
                            href="excluir.php?id=<?= $categoria["id"] ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Deseja excluir esta categoria?')">

                            <i class="bi bi-trash"></i>

                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php

include "../includes/footer.php";

?>