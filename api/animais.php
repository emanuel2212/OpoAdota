<?php
// api/animais.php
require_once __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/consultas.php';

function com_foto(array $a): array
{
    $a['foto'] = foto_animal($a);
    return $a;
}

try {
    if (isset($_GET['id'])) {
        $animal = procurar_animal($ligacao, (int) $_GET['id']);
        $animal ? json_resposta(com_foto($animal)) : json_resposta(['erro' => 'Animal não encontrado'], 404);
    }
    $limite = isset($_GET['limite']) ? max(1, (int) $_GET['limite']) : null;
    json_resposta(array_map('com_foto', listar_animais($ligacao, $limite)));
} catch (PDOException $e) {
    error_log($e->getMessage());
    json_resposta(['erro' => 'Erro ao consultar a base de dados'], 500);
}