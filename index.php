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

include __DIR__ . '/includes/header.php';
?>

  <main>
  <section class="hero">
    <h1>Um novo lar começa aqui</h1>
    <p>A plataforma que junta adoção, doações e animais perdidos em Portugal — tudo num só lugar.</p>
    <div class="hero-botoes">
      <a href="adotar.php" class="btn-principal">Quero Adotar</a>
      <a href="perdidos.php#reportar" class="btn-secundario">Reportar Animal Perdido</a>
    </div>
  </section>

    <section>
      <div class="section-head">
        <h2>Destaques para Adoção</h2>
      </div>

      <div class="animais-grid">
<?php foreach ($destaques as $animal): ?>
<?php include __DIR__ . '/includes/card-animal.php'; ?>
<?php endforeach; ?>
      </div>
    </section>

    <section>
      <div class="section-head">
        <h2>Últimos Animais Perdidos</h2>
      </div>

      <div class="perdidos-grid">
<?php foreach ($ultimos_perdidos as $perdido): ?>
<?php include __DIR__ . '/includes/card-perdido.php'; ?>
<?php endforeach; ?>
      </div>
    </section>

  </main>

<?php $scripts_rodape = "\n  <script src=\"js/main.js\" defer></script>\n"; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
