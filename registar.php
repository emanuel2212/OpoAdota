
<?php

session_start();
require_once "includes/database.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $palavra_passe = $_POST["palavra_passe"];
    $confirmar_palavra_passe = $_POST["confirmar_palavra_passe"];

    if ($nome === "" || $email === "") {
        $erro = "Preencha todos os campos.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Introduza um email válido.";

    } elseif ($palavra_passe !== $confirmar_palavra_passe) {
        $erro = "As palavras-passe não coincidem.";

    } elseif (strlen($palavra_passe) < 8) {
        $erro = "A palavra-passe deve ter pelo menos 8 caracteres.";

    } else {

        $consulta = $ligacao->prepare(
            "SELECT id FROM utilizadores WHERE email = ?"
        );

        $consulta->execute([$email]);

        if ($consulta->fetch()) {

            $erro = "Este email já está registado.";

        } else {

            $palavra_passe_encriptada = password_hash(
                $palavra_passe,
                PASSWORD_DEFAULT
            );

            $consulta = $ligacao->prepare(
                "INSERT INTO utilizadores (nome, email, palavra_passe)
                 VALUES (?, ?, ?)"
            );

            $consulta->execute([
                $nome,
                $email,
                $palavra_passe_encriptada
            ]);

            header("Location: login.php");
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Criar Conta - OpoAdota</title>

    <link rel="stylesheet" href="css/autenticacao.css">
</head>

<body>

    <div class="pagina-autenticacao">

        <div class="caixa-autenticacao">

            <a href="index.php" class="logotipo">OpoAdota.</a>

            <h1>Criar Conta</h1>

            <p class="subtitulo">
                Junta-te ao OpoAdota e ajuda os animais
                a encontrar um novo lar.
            </p>

            <?php if ($erro !== ""): ?>

                <div class="mensagem-erro">
                    <?= htmlspecialchars($erro) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="campo">
                    <label for="nome">Nome completo</label>

                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        placeholder="O teu nome"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="exemplo@email.com"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="palavra_passe">Palavra-passe</label>

                    <input
                        type="password"
                        id="palavra_passe"
                        name="palavra_passe"
                        placeholder="Mínimo de 8 caracteres"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="confirmar_palavra_passe">
                        Confirmar palavra-passe
                    </label>

                    <input
                        type="password"
                        id="confirmar_palavra_passe"
                        name="confirmar_palavra_passe"
                        placeholder="Repete a palavra-passe"
                        required
                    >
                </div>

                <button type="submit" class="botao-principal">
                    Criar Conta
                </button>

            </form>

            <p class="texto-alternativo">
                Já tens conta?
                <a href="login.php">Inicia sessão</a>
            </p>

            <a href="index.php" class="voltar-inicio">
                Voltar à página inicial
            </a>

        </div>

    </div>

</body>
</html>
