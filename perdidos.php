<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/consultas.php';

$pagina = 'perdidos';
$titulo = SITE_NOME . ' | Animais Perdidos';
$completo = true;
$perdidos = listar_perdidos($ligacao);
