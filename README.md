# OPO Adota

Plataforma web para adoção de animais, doações e animais perdidos na região do Porto.

Projeto académico — ISPGAYA | CTeSP TPSI.

## Páginas

- `index.php` — página inicial
- `adotar.php` — animais disponíveis para adoção
- `animal.php?id=N` — detalhe de um animal (pedido de adoção e doações)
- `perdidos.php` — animais perdidos e formulário de anúncio
- `sobre.php` — sobre nós
- `ajudar.php` — como ajudar

## Estrutura

- `includes/` — `config.php` (constantes), `helpers.php` (funções), `database.php` (ligação PDO), `consultas.php` (SQL), partials (`header`, `footer`, `card-animal`, `card-perdido`)
- `doar.php` — regista doações (tabela `doacoes`)
- `scripts/baixar_imagens.php` — descarrega fotos para `img/animais/` e `img/perdidos/`
- `sql/opoadota.sql` — base de dados MySQL (tabelas, dados iniciais e consultas)
- `css/style.css`, `js/main.js`, `img/`

## Como correr

Colocar a pasta no servidor (XAMPP/htdocs) e abrir `http://localhost/...`, ou, dentro da pasta do projeto:

    php -S localhost:8000

Base de dados: importar `sql/opoadota.sql` no phpMyAdmin (`http://localhost/phpmyadmin`).
As páginas leem e gravam na base `opo_adota` (utilizadores, animais, perdidos, pedidos de adoção e doações).

Fotos: o SQL já traz links de fotos da internet (loremflickr.com). Para usar fotos tuas, põe o ficheiro em `img/animais/` e altera a coluna `foto` (ex.: `img/animais/bolota.jpg`). Opcional: `php scripts/baixar_imagens.php` descarrega-as para o disco.
