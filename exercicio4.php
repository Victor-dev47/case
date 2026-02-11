<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $faixa = isset($_POST['faixa']) ? (int)$_POST['faixa'] : 0;
    $salario = isset($_POST['salario']) ? (float)$_POST['salario'] : 0;
    
    $plr = 0;
    $descricao = '';
    
    if ($salario <= 0) {
        $resultado = '<div class="erro">Erro: Salário deve ser maior que zero!</div>';
    } else {
        switch ($faixa) {
            case 1:
                $plr = ($salario * 0.07) + 500;
                $descricao = "Faixa 1 (Até R$ 800,00): 7% do salário + R$ 500,00";
                break;
            case 2:
                $plr = ($salario * 0.10) + 800;
                $descricao = "Faixa 2 (Até R$ 1.500,00): 10% do salário + R$ 800,00";
                break;
            case 3:
                $plr = ($salario * 0.12) + 1000;
                $descricao = "Faixa 3 (Até R$ 2.300,00): 12% do salário + R$ 1.000,00";
                break;
            case 4:
                $plr = ($salario * 0.15) + 1200;
                $descricao = "Faixa 4 (Até R$ 3.500,00): 15% do salário + R$ 1.200,00";
                break;
            case 5:
                $plr = 1200;
                $descricao = "Faixa 5 (Superior a R$ 3.500,00): R$ 1.200,00 fixo";
                break;
            default:
                $resultado = '<div class="erro">Erro: Selecione uma faixa salarial válida!</div>';
        }
        
        if ($faixa >= 1 && $faixa <= 5) {
            $resultado = "
                <div class='sucesso'>
                    <h3>Cálculo de PLR</h3>
                    <p><strong>Faixa:</strong> $descricao</p>
                    <p><strong>Salário:</strong> R$ " . number_format($salario, 2, ',', '.') . "</p>
                    <p><strong>PLR Recebida:</strong> R$ " . number_format($plr, 2, ',', '.') . "</p>
                </div>
            ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 4 - Cálculo de PLR</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        form {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #0056b3;
        }
        .resultado {
            margin-top: 30px;
            padding: 20px;
            border-radius: 8px;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .sucesso {
            border-left: 4px solid #28a745;
            background-color: #f0f9f7;
        }
        .sucesso h3 {
            color: #28a745;
            margin-top: 0;
        }
        .sucesso p {
            color: #333;
            margin: 10px 0;
        }
        .erro {
            border-left: 4px solid #dc3545;
            background-color: #fef5f5;
            color: #dc3545;
            padding: 15px;
        }
        .table-info {
            margin-top: 30px;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .table-info h3 {
            color: #333;
            margin-top: 0;
        }
        .table-info table {
            width: 100%;
            border-collapse: collapse;
        }
        .table-info th, .table-info td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .table-info th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Cálculo de PLR - Participação nos Lucros</h1>
    
    <form method="POST">
        <div class="form-group">
            <label for="faixa">Selecione a Faixa Salarial:</label>
            <select id="faixa" name="faixa" required>
                <option value="">-- Escolha uma faixa --</option>
                <option value="1">Faixa 1: Até R$ 800,00</option>
                <option value="2">Faixa 2: Até R$ 1.500,00</option>
                <option value="3">Faixa 3: Até R$ 2.300,00</option>
                <option value="4">Faixa 4: Até R$ 3.500,00</option>
                <option value="5">Faixa 5: Superior a R$ 3.500,00</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="salario">Digite o Salário (R$):</label>
            <input type="number" id="salario" name="salario" step="0.01" min="0" placeholder="Ex: 1200.00" required>
        </div>
        
        <button type="submit">Calcular PLR</button>
    </form>

    <?php if ($resultado) echo $resultado; ?>

    <div class="table-info">
        <h3>Tabela de PLR por Faixa Salarial</h3>
        <table>
            <tr>
                <th>Faixa</th>
                <th>Faixa Salarial</th>
                <th>Cálculo</th>
            </tr>
            <tr>
                <td>1</td>
                <td>Até R$ 800,00</td>
                <td>7% do salário + R$ 500,00</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Até R$ 1.500,00</td>
                <td>10% do salário + R$ 800,00</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Até R$ 2.300,00</td>
                <td>12% do salário + R$ 1.000,00</td>
            </tr>
            <tr>
                <td>4</td>
                <td>Até R$ 3.500,00</td>
                <td>15% do salário + R$ 1.200,00</td>
            </tr>
            <tr>
                <td>5</td>
                <td>Superior a R$ 3.500,00</td>
                <td>R$ 1.200,00 (fixo)</td>
            </tr>
        </table>
    </div>
</body>
</html>