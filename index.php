<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/consultas.php';

$pagina = 'inicio';
$titulo = SITE_NOME . ' | Início';

$destaques = listar_animais($ligacao, 2);          // 2 primeiros animais
$ultimos_perdidos = listar_perdidos($ligacao, 2);  // 2 mais recentes
$completo = false;
