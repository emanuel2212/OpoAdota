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
