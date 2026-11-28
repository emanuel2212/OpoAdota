<?php
// api/perdidos.php
require_once __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/consultas.php';

try {
    $limite = isset($_GET['limite']) ? max(1, (int) $_GET['limite']) : null;
    $perdidos = array_map(function ($p) {
        $p['foto'] = foto_perdido($p);
        return $p;
    }, listar_perdidos($ligacao, $limite));
    json_resposta($perdidos);
} catch (PDOException $e) {
    error_log($e->getMessage());
    json_resposta(['erro' => 'Erro ao consultar a base de dados'], 500);
}