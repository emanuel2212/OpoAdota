<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/consultas.php';

// Animal pedido via URL: animal.php?id=1 (por defeito, o primeiro)
$id = (int) ($_GET['id'] ?? 1);
$animal = procurar_animal($ligacao, $id);

$pagina = '';
if ($animal === null) {
    http_response_code(404);
    $titulo = SITE_NOME . ' | Animal não encontrado';
} else {
    $titulo = SITE_NOME . ' | ' . $animal['nome'];
}

// Validação no servidor do pedido de adoção (POST)
$doacao = $_GET['doacao'] ?? '';
$erros = [];
$sucesso = false;
$nome = '';
$contacto = '';
$mensagem = '';

if ($animal !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = limpar($_POST['nome'] ?? '');
    $contacto = limpar($_POST['contacto'] ?? '');
    $mensagem = limpar($_POST['mensagem'] ?? '');

    if (empty($nome)) {
        $erros[] = 'Indica o teu nome.';
    }
    if (empty($contacto) || !contacto_valido($contacto)) {
        $erros[] = 'Indica um e-mail ou telefone válido.';
    }
    if (empty($mensagem)) {
        $erros[] = 'Escreve uma pequena mensagem.';
    }
    if (count($erros) === 0) {
        inserir_pedido_adocao($ligacao, $animal['id'], $nome, $contacto, $mensagem);
        $sucesso = true;
        $nome = $contacto = $mensagem = '';
    }
}

include __DIR__ . '/includes/header.php';
?>

  <main>
<?php if ($animal === null): ?>
    <section>
      <div class="section-head">
        <h2>Animal não encontrado</h2>
      </div>
      <p>Este animal já não está disponível. <a href="adotar.php">Ver todos os animais para adoção →</a></p>
    </section>
<?php else:
    $percentagem = $animal['objetivo'] > 0
        ? min(100, (int) round($animal['angariado'] / $animal['objetivo'] * 100))
        : 0;
?>
    <section>
      <div class="animal-detalhe">
        <div class="foto-grande">
          <img src="<?= e(foto_ou_padrao($animal['foto'])) ?>" alt="Foto de <?= e($animal['nome']) ?>">
        </div>

        <div>
          <h1><?= e($animal['nome']) ?></h1>
          <p><?= e($animal['descricao']) ?></p>

          <ul class="ficha">
            <li><strong>Espécie:</strong> <?= e($animal['especie']) ?></li>
            <li><strong>Idade:</strong> <?= e(formatar_idade($animal['idade_meses'])) ?></li>
            <li><strong>Localização:</strong> <?= e($animal['local']) ?></li>
            <li><strong>Porte:</strong> <?= e($animal['porte']) ?></li>
            <li><strong>Vacinado:</strong> <?= $animal['vacinado'] ? 'Sim' : 'Não' ?></li>
            <li><strong>Esterilizado:</strong> <?= $animal['esterilizado'] ? 'Sim' : 'Não' ?></li>
          </ul>

<?php if ($sucesso): ?>
          <p class="aviso aviso-ok" role="status">Pedido enviado! Entraremos em contacto contigo em breve.</p>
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

          <form class="form-contacto" method="post" action="animal.php?id=<?= (int) $animal['id'] ?>">
            <div>
              <label for="nome">O teu nome</label>
              <input type="text" id="nome" name="nome" placeholder="Nome completo" value="<?= e($nome) ?>" required>
            </div>
            <div>
              <label for="contacto">Contacto</label>
              <input type="text" id="contacto" name="contacto" placeholder="Telefone ou email" value="<?= e($contacto) ?>" required>
            </div>
            <div>
              <label for="mensagem">Mensagem</label>
              <textarea id="mensagem" name="mensagem" rows="4" placeholder="Fala-nos um pouco sobre a tua casa e rotina..." required><?= e($mensagem) ?></textarea>
            </div>
            <button type="submit" class="btn-principal">Quero Adotar <?= e($animal['nome']) ?></button>
          </form>

          <!-- Caixa de doação: grava em doar.php (tabela doacoes) -->
          <div class="doacao-box" id="doacao">
            <h3>Ajuda a cobrir os cuidados de <?= e($animal['nome']) ?></h3>

<?php if ($doacao === 'ok'): ?>
            <p class="aviso aviso-ok" role="status">Obrigado pela tua doação!</p>
<?php elseif ($doacao === 'erro'): ?>
            <p class="aviso aviso-erro" role="alert">Não foi possível registar a doação. Indica um valor entre 1€ e 10000€.</p>
<?php endif; ?>

            <div class="doacao-valores">
              <span class="angariado" id="valor-angariado"><?= number_format($animal['angariado'], 0, ',', ' ') ?>€ angariados</span>
              <span class="objetivo" id="valor-objetivo">de <?= number_format($animal['objetivo'], 0, ',', ' ') ?>€</span>
            </div>

            <div class="barra-progresso">
              <div class="preenchido" id="barra-preenchida" style="width: <?= $percentagem ?>%;"></div>
            </div>
            <p class="doacao-percentagem" id="texto-percentagem"><?= $percentagem ?>% do objetivo atingido</p>

            <form method="post" action="doar.php">
              <input type="hidden" name="animal_id" value="<?= (int) $animal['id'] ?>">

              <div class="doacao-botoes">
                <button type="submit" name="valor" value="5">Doar 5€</button>
                <button type="submit" name="valor" value="10">Doar 10€</button>
                <button type="submit" name="valor" value="25">Doar 25€</button>
                <div class="valor-custom">
                  <label for="valor-personalizado" class="so-leitores">Outro valor (€)</label>
                  <input type="number" id="valor-personalizado" name="valor_personalizado" placeholder="Outro valor (€)" min="1" max="10000" step="0.01">
                  <button type="submit" name="valor" value="outro">Doar</button>
                </div>
              </div>

              <label class="checkbox-anonimo">
                <input type="checkbox" id="doacao-anonima" name="anonima" value="1">
                Quero doar de forma anónima (o meu nome não é mostrado)
              </label>
            </form>
          </div>
        </div>
      </div>
    </section>
<?php endif; ?>
  </main>

<?php include __DIR__ . '/includes/footer.php'; ?>
