<?php
// Descarrega fotos reais de animais da internet para img/animais/ e img/perdidos/.
// Correr UMA vez, no terminal, dentro da pasta do projeto:
//     php scripts/baixar_imagens.php          (só descarrega as que faltam)
//     php scripts/baixar_imagens.php --forcar (volta a descarregar todas)
//
// Fontes públicas e gratuitas:
//   cães   -> dog.ceo (Dog CEO API)
//   gatos  -> thecatapi.com
//   outros -> loremflickr.com (fotos Creative Commons do Flickr)
// As fotos são aleatórias: para usar a foto do animal verdadeiro, substitui o
// ficheiro pelo teu, mantendo o mesmo nome (ex.: img/animais/bolota.jpg).

$forcar = in_array('--forcar', $argv ?? [], true);
$raiz = dirname(__DIR__);

$contexto = stream_context_create([
    'http' => ['header' => "User-Agent: OpoAdota-ISPGAYA/1.0\r\n", 'timeout' => 20, 'follow_location' => 1],
]);

function url_cao(): ?string {
    global $contexto;
    $json = @file_get_contents('https://dog.ceo/api/breeds/image/random', false, $contexto);
    return $json ? (json_decode($json, true)['message'] ?? null) : null;
}
function url_gato(): ?string {
    global $contexto;
    $json = @file_get_contents('https://api.thecatapi.com/v1/images/search', false, $contexto);
    return $json ? (json_decode($json, true)[0]['url'] ?? null) : null;
}
function url_outro(string $palavra): string {
    return 'https://loremflickr.com/640/480/' . $palavra . '?lock=' . random_int(1, 99999);
}

// ficheiro => tipo
$fotos = [
    'img/animais/bolota.jpg' => 'cao',
    'img/animais/mimi.jpg'   => 'gato',
    'img/animais/rex.jpg'    => 'cao',
    'img/animais/simba.jpg'  => 'gato',
    'img/animais/nino.jpg'   => 'rabbit',
    'img/animais/filipa.jpg' => 'cao',
    'img/perdidos/toto.jpg'  => 'cao',
    'img/perdidos/luna.jpg'  => 'gato',
    'img/perdidos/piu.jpg'   => 'bird',
];

foreach (['img/animais', 'img/perdidos'] as $pasta) {
    if (!is_dir("$raiz/$pasta")) {
        mkdir("$raiz/$pasta", 0777, true);
    }
}

foreach ($fotos as $ficheiro => $tipo) {
    $destino = "$raiz/$ficheiro";
    if (is_file($destino) && !$forcar) {
        echo "já existe: $ficheiro\n";
        continue;
    }
    $url = match ($tipo) {
        'cao'   => url_cao(),
        'gato'  => url_gato(),
        default => url_outro($tipo),
    };
    $dados = $url ? @file_get_contents($url, false, $contexto) : false;
    if ($dados === false || strlen($dados) < 2000) {
        echo "FALHOU:   $ficheiro (sem ligação à internet ou fonte indisponível)\n";
        continue;
    }
    file_put_contents($destino, $dados);
    echo "descarregada: $ficheiro\n";
}
echo "Concluído.\n";
