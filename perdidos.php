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

      <form class="form-contacto" method="post" action="perdidos.php#reportar">
        <div>
          <label for="nome-animal">Nome do animal</label>
          <input type="text" id="nome-animal" name="nome_animal" placeholder="Ex: Toto" value="<?= e($campos['nome_animal']) ?>" required>
        </div>
        <div>
          <label for="local">Última localização vista</label>
          <input type="text" id="local" name="local" placeholder="Ex: Vila Nova de Gaia" value="<?= e($campos['local']) ?>" required>
        </div>
        <div>
          <label for="contacto">O teu contacto</label>
          <input type="text" id="contacto" name="contacto" placeholder="Telefone ou email" value="<?= e($campos['contacto']) ?>" required>
        </div>
        <div>
          <label for="descricao">Descrição</label>
          <textarea id="descricao" name="descricao" rows="4" placeholder="Raça, cor, sinais particulares..."><?= e($campos['descricao']) ?></textarea>
        </div>
        <button type="submit" class="btn-principal">Publicar Anúncio</button>
      </form>
    </section>
  </main>

<?php include __DIR__ . '/includes/footer.php'; ?>
