<?php

require_once "../bootstrap.php";

verificarLogin();

include "../includes/header.php";
include "../includes/menu.php";

?>

<h2 class="mb-4">

    Nova Categoria

</h2>

<div class="card">

    <div class="card-body">

        <form action="salvar.php" method="POST">

            <div class="mb-3">

                <label class="form-label">

                    Nome da Categoria

                </label>

                <input
                    type="text"
                    name="nome"
                    class="form-control"
                    maxlength="100"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Situação

                </label>

                <select
                    name="ativo"
                    class="form-select">

                    <option value="1">

                        Ativa

                    </option>

                    <option value="0">

                        Inativa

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