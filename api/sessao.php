<?php
// api/sessao.php
require_once __DIR__ . '/../includes/api.php';

session_start();

if (isset($_SESSION['utilizador_id'])) {
    json_resposta(['logado' => true, 'nome' => $_SESSION['utilizador_nome']]);
}
json_resposta(['logado' => false]);