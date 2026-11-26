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

      <!-- Filtro por espécie, feito só com HTML/CSS (radio + :checked) -->
      <input type="radio" name="filtro" id="filtro-todos" checked>
      <input type="radio" name="filtro" id="filtro-caes">
      <input type="radio" name="filtro" id="filtro-gatos">
      <input type="radio" name="filtro" id="filtro-outros">

      <div class="filtros">
        <label for="filtro-todos">Todos</label>
        <label for="filtro-caes">Cães</label>
        <label for="filtro-gatos">Gatos</label>
        <label for="filtro-outros">Outros</label>
      </div>

      <div class="animais-grid">
<?php foreach ($animais as $animal): ?>
<?php include __DIR__ . '/includes/card-animal.php'; ?>
<?php endforeach; ?>
      </div>
<?php if (count($animais) === 0): ?>
      <p>Neste momento não há animais disponíveis para adoção.</p>
<?php endif; ?>
    </section>
  </main>

<?php include __DIR__ . '/includes/footer.php'; ?>
