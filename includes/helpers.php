<?php
// Funções auxiliares (Sessões 08 e 09) — princípio DRY

// Limpa e higieniza texto vindo de formulários (contra XSS)
function sanitizar($valor): string
{
    return htmlspecialchars(trim((string) ($valor ?? '')));
}

// Só apara os espaços (para gravar na BD). O escape faz-se na saída, com e().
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

// Devolve a foto: um link da internet (http/https), um ficheiro local que exista,
// ou, caso contrário, uma imagem por defeito
function foto_ou_padrao(?string $foto, string $padrao = 'img/perdidos/perdido1.jpg'): string
{
    if ($foto !== null && preg_match('#^https?://#', $foto) === 1) {
        return $foto;
    }
    if ($foto !== null && $foto !== '' && is_file(__DIR__ . '/../' . $foto)) {
        return $foto;
    }
    return $padrao;
}

// Fotos de reserva por tema (links diretos: dog.ceo, thecatapi.com e Wikimedia Commons)
const FOTOS_TEMA = [
    'dog' => [
        'https://images.dog.ceo/breeds/kelpie/n02105412_2454.jpg',
        'https://images.dog.ceo/breeds/dane-great/n02109047_282.jpg',
        'https://images.dog.ceo/breeds/bluetick/n02088632_2060.jpg',
        'https://images.dog.ceo/breeds/schipperke/n02104365_1837.jpg',
        'https://images.dog.ceo/breeds/bouvier/n02106382_2105.jpg',
        'https://images.dog.ceo/breeds/shihtzu/n02086240_8489.jpg',
    ],
    'cat' => [
        'https://cdn2.thecatapi.com/images/dfn.jpg',
        'https://cdn2.thecatapi.com/images/e7u.jpg',
        'https://cdn2.thecatapi.com/images/b76.jpg',
        'https://cdn2.thecatapi.com/images/585.jpg',
        'https://cdn2.thecatapi.com/images/db1.jpg',
    ],
    'rabbit' => [
        'https://commons.wikimedia.org/wiki/Special:FilePath/Oryctolagus_cuniculus_Tasmania_2.jpg?width=640',
    ],
];

// Escolhe, para um tema, uma foto diferente conforme o número (id do animal)
function foto_reserva(string $tema, int $n): string
{
    $lista = FOTOS_TEMA[$tema] ?? FOTOS_TEMA['dog'];
    return $lista[$n % count($lista)];
}

// Foto de um animal: a da base de dados (link ou ficheiro) ou, se faltar, uma foto
// de reserva diferente por animal (do tema certo), escolhida pelo id.
function foto_animal(array $animal): string
{
    $foto = $animal['foto'] ?? null;
    if ($foto !== null && (preg_match('#^https?://#', $foto) === 1 || is_file(__DIR__ . '/../' . $foto))) {
        return $foto;
    }
    $tema = ['Cão' => 'dog', 'Gato' => 'cat', 'Coelho' => 'rabbit'][$animal['especie'] ?? ''] ?? 'dog';
    return foto_reserva($tema, (int) $animal['id']);
}

// Foto de um animal perdido (mesma lógica; sem espécie, alterna cão/gato/cão)
function foto_perdido(array $perdido): string
{
    $foto = $perdido['foto'] ?? null;
    if ($foto !== null && (preg_match('#^https?://#', $foto) === 1 || is_file(__DIR__ . '/../' . $foto))) {
        return $foto;
    }
    $tema = ['dog', 'cat', 'dog'][(int) $perdido['id'] % 3];
    return foto_reserva($tema, (int) $perdido['id']);
}
