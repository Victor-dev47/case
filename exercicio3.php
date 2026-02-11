<?php
error_reporting(E_ALL);     
ini_set('display_errors', 1);

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valor = isset($_POST['valor']) ? (float)$_POST['valor'] : 0;
    $forma = isset($_POST['forma']) ? (int)$_POST['forma'] : 0;
    
    $descricao = '';
    $taxa = 0;

    switch ($forma) {
        case 1:
            $descricao = "Dinheiro";
            $taxa = -5; // desconto
            break;
        case 2:
            $descricao = "Cheque";
            $taxa = 0;
            break;
        case 3:
            $descricao = "Cartão";
            $taxa = 5; // taxa
            break;
        default:
            $descricao = "Forma inválida";
            $taxa = 0;
    }
    
    $valorFinal = $valor + ($valor * $taxa / 100);
    $resultado = "Valor: R$ " . number_format($valor, 2, ',', '.') . " | Forma: $descricao | Taxa: $taxa% | Total: R$ " . number_format($valorFinal, 2, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 3 - Switch Case</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: 50px auto; }
        form { background: #f0f0f0; padding: 20px; border-radius: 4px; }
        input, select { padding: 8px; margin: 10px 0; width: 100%; box-sizing: border-box; }
        button { padding: 10px; background: #007bff; color: white; border: none; cursor: pointer; }
        .resultado { margin-top: 20px; padding: 15px; background: #d4edda; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Pagamento com Switch Case</h1>
    <form method="POST">
        <label>Valor (R$):</label>
        <input type="number" name="valor" step="0.01" required>
        
        <label>Forma de Pagamento:</label>
        <select name="forma" required>
            <option value="">-- Selecione --</option>
            <option value="1">Dinheiro (-5%)</option>
            <option value="2">Cheque (0%)</option>
            <option value="3">Cartão (+5%)</option>
        </select>
        
        <button type="submit">Calcular</button>
    </form>
    
    <?php if ($resultado) echo "<div class='resultado'>$resultado</div>"; ?>
</body>
</html>