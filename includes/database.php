<?php

$servidor      = "localhost";
$base_dados    = "opo_adota";
$utilizador    = "root";
$palavra_passe = "";

try {
    $ligacao = new PDO(
        "mysql:host=$servidor;dbname=$base_dados;charset=utf8mb4",
        $utilizador,
        $palavra_passe,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT            => 3, // não ficar à espera muito tempo
        ]
    );
} catch (PDOException $erro) {
    error_log('Falha na ligação à BD: ' . $erro->getMessage()); // detalhe só no log

    http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['erro' => 'Base de dados indisponível'], JSON_UNESCAPED_UNICODE);
    exit;
}