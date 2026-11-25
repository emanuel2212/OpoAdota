<?php

$servidor = "localhost";
$base_dados = "opo_adota";
$utilizador = "root";
$palavra_passe = "";

try {

    $ligacao = new PDO(
        "mysql:host=$servidor;dbname=$base_dados;charset=utf8mb4",
        $utilizador,
        $palavra_passe
    );

    $ligacao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $erro) {

    die("Erro na ligação à base de dados.");

}

?>