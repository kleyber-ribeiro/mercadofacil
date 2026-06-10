<?php

require_once "../bootstrap.php";

verificarLogin();

$id = (int)($_GET["id"] ?? 0);

$sql = "SELECT * FROM usuarios WHERE id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {

    header("Location: index.php");
    exit();

}

include "../includes/header.php";
include "../includes/menu.php";

?>

<h2 class="mb-4">Editar Usuário</h2>

<div class="card">

    <div class="card-body">

        <form action="atualizar.php" method="POST">

            <input
                type="hidden"
                name="id"
                value="<?= $usuario["id"] ?>">

            <div class="mb-3">

                <label class="form-label">Nome</label>

                <input
                    type="text"
                    name="nome"
                    class="form-control"
                    value="<?= htmlspecialchars($usuario["nome"]) ?>"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">E-mail</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="<?= htmlspecialchars($usuario["email"]) ?>"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">Senha</label>

                <input
                    type="text"
                    name="senha"
                    class="form-control"
                    value="<?= htmlspecialchars($usuario["senha"]) ?>"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">Situação</label>

                <select
                    name="ativo"
                    class="form-select">

                    <option value="1"
                        <?= $usuario["ativo"] ? "selected" : "" ?>>

                        Ativo

                    </option>

                    <option value="0"
                        <?= !$usuario["ativo"] ? "selected" : "" ?>>

                        Inativo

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