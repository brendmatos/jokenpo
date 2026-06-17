<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

function verificarResultado($jogador, $computador)
{
    if ($jogador == $computador) {
        return "Empate";
    }

    if (
        ($jogador == "Pedra" && $computador == "Tesoura") ||
        ($jogador == "Papel" && $computador == "Pedra") ||
        ($jogador == "Tesoura" && $computador == "Papel")
    ) {
        return "Você venceu!";
    }

    return "Computador venceu!";
}

$resultado = "";
$jogador = "";
$computador = "";

if (isset($_POST["jogada"])) {

    $jogador = $_POST["jogada"];

    $opcoes = [
        1 => "Pedra",
        2 => "Papel",
        3 => "Tesoura"
    ];

    $computador = $opcoes[rand(1, 3)];

    $resultado = verificarResultado($jogador, $computador);
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jokenpô</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <h1>Jokenpô</h1>

    <p class="subtitulo">
        Escolha uma opção para jogar contra o computador
    </p>

    <form method="POST">

        <button type="submit" name="jogada" value="Pedra">
            Pedra
        </button>

        <button type="submit" name="jogada" value="Papel">
            Papel
        </button>

        <button type="submit" name="jogada" value="Tesoura">
            Tesoura
        </button>

    </form>

    <?php if (!empty($resultado)) : ?>

        <?php
        $classe = "";

        if ($resultado == "Você venceu!") {
            $classe = "vitoria";
        } elseif ($resultado == "Computador venceu!") {
            $classe = "derrota";
        } else {
            $classe = "empate";
        }
        ?>

        <div class="resultado">

            <h2>Resultado da Rodada</h2>

            <div class="jogadas">

                <div class="card">
                    <h3>Jogador</h3>
                    <p><?= $jogador ?></p>
                </div>

                <div class="vs">VS</div>

                <div class="card">
                    <h3>Computador</h3>
                    <p><?= $computador ?></p>
                </div>

            </div>

            <h2 class="<?= $classe ?>">
                <?= $resultado ?>
            </h2>

            <a href="index.php">
                <button class="novo-jogo">
                    Jogar Novamente
                </button>
            </a>

        </div>

    <?php endif; ?>

</div>

</body>
</html>