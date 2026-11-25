
<?php

session_start();
require_once "includes/database.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $palavra_passe = $_POST["palavra_passe"];

    if ($email === "" || $palavra_passe === "") {

        $erro = "Preencha todos os campos.";

    } else {

        $consulta = $ligacao->prepare(
            "SELECT * FROM utilizadores WHERE email = ?"
        );

        $consulta->execute([$email]);

        $utilizador = $consulta->fetch(PDO::FETCH_ASSOC);

        if ($utilizador && password_verify(
            $palavra_passe,
            $utilizador["palavra_passe"]
        )) {

            session_regenerate_id(true);

            $_SESSION["utilizador_id"] = $utilizador["id"];
            $_SESSION["utilizador_nome"] = $utilizador["nome"];
            $_SESSION["utilizador_email"] = $utilizador["email"];

            header("Location: index.php");
            exit;

        } else {

            $erro = "Email ou palavra-passe incorretos.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar Sessão - OpoAdota</title>

    <link rel="stylesheet" href="css/autenticacao.css">
</head>

<body>

    <div class="pagina-autenticacao">

        <div class="caixa-autenticacao">

            <a href="index.php" class="logotipo">OpoAdota.</a>

            <h1>Bem-vindo de volta!</h1>

            <p class="subtitulo">
                Inicia sessão para continuares a ajudar os animais.
            </p>

            <?php if ($erro !== ""): ?>

                <div class="mensagem-erro">
                    <?= htmlspecialchars($erro) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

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
                        placeholder="A tua palavra-passe"
                        required
                    >

                </div>

                <button type="submit" class="botao-principal">
                    Entrar
                </button>

            </form>

            <p class="texto-alternativo">
                Ainda não tens conta?
                <a href="registar.php">Regista-te</a>
            </p>

            <a href="index.php" class="voltar-inicio">
                Voltar à página inicial
            </a>

        </div>

    </div>

</body>
</html>
