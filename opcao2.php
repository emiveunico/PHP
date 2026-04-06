<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Black Friday</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2> Black Friday</h2>

    <form method="POST">
        <input type="number" step="0.01" name="valor" placeholder="Valor da compra" required>
        <input type="text" name="cupom" placeholder="Cupom de desconto">

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_POST) {
        $valor = $_POST['valor'];
        $cupom = strtoupper($_POST['cupom']);
        $desconto = 0;

        if ($valor > 500) {
            $desconto += $valor * 0.10;
        }

        if ($cupom == "AMIGAO10") {
            $desconto += 10;
        }

        $final = $valor - $desconto;

        echo "<div class='resultado'>
        Valor Original: R$ " . number_format($valor, 2, ',', '.') . "<br>
        Desconto: R$ " . number_format($desconto, 2, ',', '.') . "<br>
        Valor Final: R$ " . number_format($final, 2, ',', '.') . "
        </div>";
    }
    ?>
</div>

</body>
</html>