<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/consultas.php';

// Só aceita pedidos POST vindos da caixa de doação de animal.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: adotar.php');
    exit;
}

$id = (int) ($_POST['animal_id'] ?? 0);
$opcao = $_POST['valor'] ?? '';
$valor = $opcao === 'outro'
    ? (float) str_replace(',', '.', (string) ($_POST['valor_personalizado'] ?? '0'))
    : (float) $opcao;
$anonima = isset($_POST['anonima']);

$estado = 'erro';
if ($id > 0 && $valor >= 1 && $valor <= 10000 && procurar_animal($ligacao, $id) !== null) {
    registar_doacao($ligacao, $id, round($valor, 2), $anonima);
    $estado = 'ok';
}

header('Location: animal.php?id=' . $id . '&doacao=' . $estado . '#doacao');
exit;
