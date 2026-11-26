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
