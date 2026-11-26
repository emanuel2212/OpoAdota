<?php
// Funções auxiliares (Sessões 08 e 09) — princípio DRY

// Limpa e higieniza texto vindo de formulários (contra XSS)
function sanitizar($valor): string
{
    return htmlspecialchars(trim((string) ($valor ?? '')));
}

// Só aparara espaços (para gravar na BD). O escape faz-se na saída, com e().
function limpar($valor): string
{
    return trim((string) ($valor ?? ''));
}
