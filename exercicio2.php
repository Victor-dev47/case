<?php
$mensagem = "";
$mes = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $n = $_POST['numero'];

    switch ($n) {
        case 1:
            $mes = "janeiro";
           
            break;

        case 2:
            $mes = "fevereiro";
            break;

        case 3:
            $mes = "março";
            break;

        case 4:
            $mes = "abril";
            break;

        case 5:
            $mes = "maio";
            break;

        case 6:
            $mes = "junho";
            break;

        case 7:
            $mes = "julho";
            break;

        case 8:
            $mes = "agosto";
            break;

        case 9:
            $mes = "setembro";
            break;

        case 10:
            $mes = "outubro";
            break;

        case 11:
            $mes = "novembro";
            break;

        case 12:
            $mes = "dezembro";
            break;

        default:
            $mensagem = "Não existe a opção desejada. Digite um número de 1 a 12.";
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

<h2>Número por extenso (1 a 12) - Switch Case</h2>

<form method="post">
    <input type="number" name="numero"  required>
    <button type="submit">Consultar</button>
</form>

<?php
if ($mensagem != "") {
    echo "<p style='color:red;'>$mensagem</p>";
} elseif ($mes != "") {
    echo "<p>Mês:$mes</p>";
}
?>


</body>
</html>