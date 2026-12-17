<?php
$resultado = null;
$erro = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $n1 = filter_input(INPUT_POST, "n1", FILTER_VALIDATE_FLOAT);
    $n2 = filter_input(INPUT_POST, "n2", FILTER_VALIDATE_FLOAT);
    $op = $_POST["operacao"] ?? "";

    if ($n1 === false || $n1 === null || $n2 === false || $n2 === null) {
        $erro = "Digite dois números válidos.";
    } else {
        switch ($op) {
            case "soma":
                $resultado = $n1 + $n2;
                break;
            case "subtracao":
                $resultado = $n1 - $n2;
                break;
            case "multiplicacao":
                $resultado = $n1 * $n2;
                break;
            case "divisao":
                if ($n2 == 0) {
                    $erro = "Não é possível dividir por zero.";
                } else {
                    $resultado = $n1 / $n2;
                }
                break;
            default:
                $erro = "Operação inválida.";
        }
    }
}
?>
<!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Calculadora</title>
<style>
        body { font-family: Arial, sans-serif; background: #f0f2f5;
               display: flex; justify-content: center; padding-top: 60px; }
        .caixa { background: #fff; padding: 30px; border-radius: 12px;
                 box-shadow: 0 2px 10px rgba(0,0,0,.1); width: 300px; }
        input, select, button { width: 100%; padding: 10px; margin: 8px 0;
                                font-size: 16px; box-sizing: border-box; }
        button { background: #4a6cf7; color: #fff; border: none;
                 border-radius: 6px; cursor: pointer; }
        .resultado { font-size: 20px; margin-top: 15px; color: #1a7f37; }
        .erro { margin-top: 15px; color: #c0392b; }
    </style>
</head>
<body>
    <div class="caixa">
        <h2>Calculadora</h2>
        <form method="POST">
            <input type="number" step="any" name="n1" placeholder="Primeiro número"
                   value="<?= htmlspecialchars($_POST['n1'] ?? '') ?>" required>

            <select name="operacao">
                <option value="soma">+ Soma</option>
                <option value="subtracao">− Subtração</option>
                <option value="multiplicacao">× Multiplicação</option>
                <option value="divisao">÷ Divisão</option>
            </select>

            <input type="number" step="any" name="n2" placeholder="Segundo número"
                   value="<?= htmlspecialchars($_POST['n2'] ?? '') ?>" required>

            <button type="submit">Calcular</button>
        </form>

        <?php if ($resultado !== null): ?>
            <div class="resultado">Resultado: <?= $resultado ?></div>
        <?php endif; ?>

        <?php if ($erro): ?>
            <div class="erro"><?= $erro ?></div>
        <?php endif; ?>
    </div>
</html>