<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$nota1 = 8;
$nota2 = 9;
$nota3 = 7;
$nota4 = 10;
$aluno = "Marcos";
$media = ($nota1 + $nota2 + $nota3 + $nota4) /4;

echo "<h1>Nome do aluno $aluno </h1>";
echo  "<p>Primeira nota $nota1 </p>";
echo "<p>Segunda nota $nota2 </p>";
echo "<p>Terceira nota $nota3 </p>";
echo "<p> Quarta nota $nota4 </p>";
echo "<p> A média é $media </p>";

if($media > 7){
    echo $aluno . " Passou"; 
} elseif($media>5){
    echo $aluno . " Está de recuperação";
}else{
    echo $aluno . " Reprovado";
}
    ?>
</body>
</html>