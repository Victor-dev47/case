<?php
$mensagem = "";
$portugues = "";
$ingles = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $n = $_POST['numero'];

    switch ($n) {
        case 0:
            $portugues = "zero";
            $ingles = "zero";
            break;

        case 1:
            $portugues = "um";
            $ingles = "one";
            break;

        case 2:
            $portugues = "dois";
            $ingles = "two";
            break;

        case 3:
            $portugues = "três";
            $ingles = "three";
            break;

        case 4:
            $portugues = "quatro";
            $ingles = "four";
            break;

        case 5:
            $portugues = "cinco";
            $ingles = "five";
            break;

        default:
            $mensagem = "Não existe a opção desejada. Digite um número de 0 a 5.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Switch Case</title>
</head>
<body>

<h2>Número por extenso (0 a 5) - Switch Case</h2>

<form method="post">
    <input type="number" name="numero" min="0" max="5" required>
    <button type="submit">Consultar</button>
</form>

<?php
if ($mensagem != "") {
    echo "<p style='color:red;'>$mensagem</p>";
} elseif ($portugues != "" && $ingles != "") {
    echo "<p>Português: $portugues</p>";
    echo "<p>Inglês: $ingles</p>";
}
?>

</body>
</html>