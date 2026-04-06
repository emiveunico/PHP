<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body class="body">
    <div class="divform">
    
<h2>Logística Express</h2>
    <form method="POST">
        Distância (km): <input type="number" name="distancia" required><br><br>
        Peso (kg): <input type="number" name="peso" required><br><br>
        
        Tipo de Envio:
        <select name="tipo">
            <option value="normal">Normal</option>
            <option value="expresso">Expresso</option>
        </select><br><br>
        
        <button type="submit">Calcular Frete</button>
    </form>
    
    <?php
if ($_POST) {
    $distancia = $_POST['distancia'];
    $peso = $_POST['peso'];
    $tipo = $_POST['tipo'];
    
    $valor = 10 + ($distancia * 0.5);
    
    if ($peso > 20) {
        $valor += 30;
        }
        
        if ($tipo == "expresso") {
            $valor *= 1.2;
            }
            
            echo "<div class=resultado>Valor do Frete: R$ " . number_format($valor, 2, ',', '.') . "</div>";
            }
            ?>
</div>

</body>
</html>