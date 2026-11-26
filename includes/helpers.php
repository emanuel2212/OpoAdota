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

// Atalho para escapar texto na saída HTML
function e($valor): string
{
    return htmlspecialchars((string) $valor);
}

// 24 -> "2 anos", 12 -> "1 ano", 8 -> "8 meses"
function formatar_idade(int $meses): string
{
    if ($meses < 12) {
        return $meses . ($meses === 1 ? ' mês' : ' meses');
    }
    $anos = intdiv($meses, 12);
    return $anos . ($anos === 1 ? ' ano' : ' anos');
}

// "2026-11-23" -> "há 2 dias" / "há 1 semana"
function tempo_decorrido(string $data): string
{
    $dias = (int) floor((time() - strtotime($data)) / 86400);
    if ($dias <= 0) {
        return 'hoje';
    }
    if ($dias === 1) {
        return 'há 1 dia';
    }
    if ($dias < 7) {
        return 'há ' . $dias . ' dias';
    }
    $semanas = intdiv($dias, 7);
    return 'há ' . $semanas . ($semanas === 1 ? ' semana' : ' semanas');
}

// Contacto válido = e-mail ou telefone português (9 dígitos)
function contacto_valido(string $contacto): bool
{
    $digitos = preg_replace('/\s+/', '', $contacto);
    return filter_var($contacto, FILTER_VALIDATE_EMAIL) !== false
        || preg_match('/^(\+351)?[239][0-9]{8}$/', $digitos) === 1;
}

// Devolve a foto do animal ou, se o ficheiro não existir, uma imagem por defeito
function foto_ou_padrao(?string $foto, string $padrao = 'img/perdidos/perdido1.jpg'): string
{
    if ($foto !== null && $foto !== '' && is_file(__DIR__ . '/../' . $foto)) {
        return $foto;
    }
    return $padrao;
}
