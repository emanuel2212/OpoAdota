<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';

$pagina = 'ajudar';
$titulo = SITE_NOME . ' | Como Ajudar';

$formas_ajudar = [
    ['titulo' => 'Doar',      'texto' => 'Cada euro ajuda a cobrir vacinas, alimentação e cuidados veterinários.'],
    ['titulo' => 'Adotar',    'texto' => 'Dá um lar a um animal que precisa de uma família.'],
    ['titulo' => 'Partilhar', 'texto' => 'Partilha os anúncios de animais perdidos para chegarem a mais pessoas.'],
];
