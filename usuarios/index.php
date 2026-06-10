<?php

require_once "../bootstrap.php";

verificarLogin();

include "../includes/header.php";
include "../includes/menu.php";

/*
|--------------------------------------------------------------------------
| Pesquisa
|--------------------------------------------------------------------------
*/

$pesquisa = trim($_GET["pesquisa"] ?? "");

if ($pesquisa != "") {

    $sql = "
        SELECT *
        FROM usuarios
        WHERE nome LIKE ?
           OR email LIKE ?
        ORDER BY nome
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "%{$pesquisa}%",
        "%{$pesquisa}%"
    ]);

} else {

    $sql = "
        SELECT *
        FROM usuarios
        ORDER BY nome
    ";

    $stmt = $pdo->query($sql);

}

$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Usuários</h2>

    <a href="novo.php" class="btn btn-success">

        <i class="bi bi-person-plus-fill"></i>

        Novo Usuário

    </a>

</div>

<form method="GET" class="row mb-4">

    <div class="col-md-10">

        <input
            type="text"
            name="pesquisa"
            class="form-control"
            placeholder="Pesquisar por nome ou e-mail..."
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

                    <th>Nome</th>

                    <th>E-mail</th>

                    <th>Status</th>

                    <th class="text-center" width="140">Ações</th>

                </tr>

            </thead>

            <tbody>

            <?php if(count($usuarios)==0){ ?>

                <tr>

                    <td colspan="5" class="text-center">

                        Nenhum usuário encontrado.

                    </td>

                </tr>

            <?php } ?>

            <?php foreach($usuarios as $usuario){ ?>

                <tr>

                    <td><?= $usuario["id"] ?></td>

                    <td><?= htmlspecialchars($usuario["nome"]) ?></td>

                    <td><?= htmlspecialchars($usuario["email"]) ?></td>

                    <td>

                        <?php if($usuario["ativo"]){ ?>

                            <span class="badge bg-success">

                                Ativo

                            </span>

                        <?php } else { ?>

                            <span class="badge bg-danger">

                                Inativo

                            </span>

                        <?php } ?>

                    </td>

                    <td>

                        <a
                            href="editar.php?id=<?= $usuario["id"] ?>"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <a
                            href="excluir.php?id=<?= $usuario["id"] ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Deseja realmente excluir este usuário?')">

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