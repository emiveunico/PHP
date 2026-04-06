<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Calculador de XP</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Calculador de XP</h2>

    <form method="POST">
        <input type="number" name="nivel" placeholder="Nível atual" required>
        <input type="number" name="xp" placeholder="XP atual" required>

        <select name="dificuldade">
            <option value="facil">Fácil</option>
            <option value="media">Média</option>
            <option value="dificil">Difícil</option>
        </select>

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_POST) {
        $nivel = $_POST['nivel'];
        $xp = $_POST['xp'];
        $dificuldade = $_POST['dificuldade'];

        $ganho = 100;

        if ($dificuldade == "media") {
            $ganho *= 1.5;
        } elseif ($dificuldade == "dificil") {
            $ganho *= 2;
        }

        $total = $xp + $ganho;

        echo "<div class='resultado'>XP Total: $total</div>";

        if ($total > 1000) {
            $novoNivel = $nivel + 1;
            echo "<div class='resultado'>PARABÉNS! Nível $novoNivel</div>";
        }
    }
    ?>
</div>

</body>
</html>