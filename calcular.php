<?php
// Recebe os dados do formulário
$numero1 = $_POST['numero1'];
$numero2 = $_POST['numero2'];
$operacao = $_POST['operacao'];

// Variáveis para armazenar o resultado e símbolo
$resultado = 0;
$simbolo = '';

// Realiza o cálculo baseado na operação escolhida
switch ($operacao) {
    case 'soma':
        $resultado = $numero1 + $numero2;
        $simbolo = '+';
        break;
    
    case 'subtracao':
        $resultado = $numero1 - $numero2;
        $simbolo = '-';
        break;
    
    case 'multiplicacao':
        $resultado = $numero1 * $numero2;
        $simbolo = '×';
        break;
    
    case 'divisao':
        if ($numero2 != 0) {
            $resultado = $numero1 / $numero2;
            $simbolo = '÷';
        } else {
            $erro = "Erro: Divisão por zero não é permitida!";
        }
        break;
    
    default:
        $erro = "Operação inválida!";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Calculadora PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        
        .resultado {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        h1 {
            color: #333;
        }
        
        .calculo {
            font-size: 24px;
            color: #555;
            margin: 20px 0;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        
        .resultado-valor {
            font-size: 36px;
            color: #4CAF50;
            font-weight: bold;
            margin: 20px 0;
        }
        
        .erro {
            color: #f44336;
            font-size: 18px;
            font-weight: bold;
            padding: 15px;
            background-color: #ffebee;
            border-radius: 5px;
            margin: 20px 0;
        }
        
        .botao-voltar {
            display: inline-block;
            padding: 12px 30px;
            background-color: #2196F3;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        
        .botao-voltar:hover {
            background-color: #0b7dda;
        }
    </style>
</head>
<body>
    <div class="resultado">
        <h1>📊 Resultado</h1>
        
        <?php if (isset($erro)): ?>
            <div class="erro">
                <?php echo $erro; ?>
            </div>
        <?php else: ?>
            <div class="calculo">
                <?php echo $numero1 . ' ' . $simbolo . ' ' . $numero2; ?>
            </div>
            
            <div class="resultado-valor">
                = <?php echo $resultado; ?>
            </div>
        <?php endif; ?>
        
        <a href="calculadora.html" class="botao-voltar">← Voltar para Calculadora</a>
    </div>
</body>
</html>
