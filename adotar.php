<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/consultas.php';

$pagina = 'adotar';
$titulo = SITE_NOME . ' | Adotar';

$animais = listar_animais($ligacao);
