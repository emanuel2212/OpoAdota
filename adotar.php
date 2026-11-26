<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/consultas.php';

$pagina = 'adotar';
$titulo = SITE_NOME . ' | Adotar';

$animais = listar_animais($ligacao);

include __DIR__ . '/includes/header.php';
?>

  <main>
    <section>
      <div class="section-head">
        <h2>Animais Disponíveis para Adoção</h2>
      </div>
