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

include __DIR__ . '/includes/header.php';
?>

  <main>
    <section id="doar">
      <div class="section-head">
        <h2>Como Ajudar</h2>
      </div>
      <p style="max-width: 720px;">
        Podes ajudar doando, adotando ou partilhando os anúncios de animais perdidos.
      </p>

      <ul class="ficha">
<?php foreach ($formas_ajudar as $forma): ?>
        <li><strong><?= e($forma['titulo']) ?>:</strong> <?= e($forma['texto']) ?></li>
<?php endforeach; ?>
      </ul>
    </section>
  </main>

<?php include __DIR__ . '/includes/footer.php'; ?>
