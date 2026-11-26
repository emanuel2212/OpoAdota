<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/consultas.php';

// Animal pedido via URL: animal.php?id=1 (por defeito, o primeiro)
$id = (int) ($_GET['id'] ?? 1);
$animal = procurar_animal($ligacao, $id);

$pagina = '';
if ($animal === null) {
    http_response_code(404);
    $titulo = SITE_NOME . ' | Animal não encontrado';
} else {
    $titulo = SITE_NOME . ' | ' . $animal['nome'];
}
