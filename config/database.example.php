<?php
/*
|--------------------------------------------------------------------------
| MercadoFácil
|--------------------------------------------------------------------------
| Exemplo de configuração do banco de dados.
| Copie este arquivo para database.php e preencha com seus dados.
|--------------------------------------------------------------------------
*/

$host = "localhost";
$banco = "mercadofacil";
$usuario = "seu_usuario";
$senha = "sua_senha";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8",
        $usuario,
        $senha
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $erro) {

    die("Erro na conexão com o banco de dados: " . $erro->getMessage());

}
