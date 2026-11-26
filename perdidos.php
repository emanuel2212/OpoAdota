<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/consultas.php';

$pagina = 'perdidos';
$titulo = SITE_NOME . ' | Animais Perdidos';
$completo = true;
$perdidos = listar_perdidos($ligacao);

// Validação no servidor do anúncio de animal perdido (POST)
$erros = [];
$sucesso = false;
$campos = ['nome_animal' => '', 'local' => '', 'contacto' => '', 'descricao' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($campos as $chave => $vazio) {
        $campos[$chave] = limpar($_POST[$chave] ?? '');
    }

    if (empty($campos['nome_animal'])) {
        $erros[] = 'Indica o nome do animal.';
    }
    if (empty($campos['local'])) {
        $erros[] = 'Indica a última localização vista.';
    }
    if (empty($campos['contacto']) || !contacto_valido($campos['contacto'])) {
        $erros[] = 'Indica um e-mail ou telefone válido.';
    }
    if (count($erros) === 0) {
        inserir_perdido($ligacao, $campos['nome_animal'], $campos['local'], $campos['contacto'], $campos['descricao']);
        $perdidos = listar_perdidos($ligacao);   // já inclui o novo anúncio
        $sucesso = true;
        foreach ($campos as $chave => $vazio) {
            $campos[$chave] = '';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

  <main>
    <section>
      <div class="section-head">
        <h2>Animais Perdidos</h2>
      </div>

      <div class="perdidos-grid">
<?php foreach ($perdidos as $perdido): ?>
<?php include __DIR__ . '/includes/card-perdido.php'; ?>
<?php endforeach; ?>
      </div>
    </section>

    <section id="reportar">
      <div class="section-head">
        <h2>Reportar um Animal Perdido</h2>
      </div>

<?php if ($sucesso): ?>
      <p class="aviso aviso-ok" role="status">Anúncio recebido! Obrigado por ajudar.</p>
<?php endif; ?>
<?php if (count($erros) > 0): ?>
      <div class="aviso aviso-erro" role="alert">
        <ul>
<?php foreach ($erros as $erro): ?>
          <li><?= e($erro) ?></li>
<?php endforeach; ?>
        </ul>
      </div>
<?php endif; ?>
