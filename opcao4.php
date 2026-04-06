<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Ganhos do Streamer</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2> Ganhos do Streamer</h2>

    <form method="POST">
        <input type="number" step="0.01" name="donates" placeholder="Donates (R$)" required>
        <input type="number" name="subs" placeholder="Número de subs" required>

        <select name="plataforma">
            <option value="twitch">Twitch</option>
            <option value="youtube">YouTube</option>
        </select>

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_POST) {
        $donates = $_POST['donates'];
        $subs = $_POST['subs'];
        $plataforma = $_POST['plataforma'];

        $valorSub = 10;
        $totalSubs = $subs * $valorSub;

        if ($plataforma == "twitch") {
            $totalSubs *= 0.5;
        } else {
            $totalSubs *= 0.7;
        }

        $totalFinal = $donates + $totalSubs;

        echo "<div class='resultado'>Total: R$ " . number_format($totalFinal, 2, ',', '.') . "</div>";

        if ($totalFinal < 100) {
            echo "<div class='resultado'>Saldo insuficiente para saque mínimo</div>";
        }
    }
    ?>
</div>

</body>
</html>