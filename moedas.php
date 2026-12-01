<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8" />
  <title>Conversor de Moedas</title>
  <style>
    body {
      font-family: Verdana, Tahoma, sans-serif;
      margin: 40px;
      background: #f5f5f5;
    }

    form,
    .resultado {
      background: #fff;
      padding: 24px;
      max-width: 420px;
      border: 1px solid #ccc;
    }

    label {
      display: block;
      margin-top: 12px;
      font-weight: bold;
    }

    input,
    select {
      width: 100%;
      padding: 8px;
      margin-top: 4px;
      box-sizing: border-box;
    }

    button {
      margin-top: 16px;
      padding: 10px 20px;
      cursor: pointer;
    }

    .resultado {
      margin-top: 20px;
    }

    .taxas {
      font-size: 0.9em;
      color: #555;
      margin-top: 8px;
    }
  </style>
</head>

<body>
  <h1>Conversor de Moedas</h1>

  <form method="post" action="">
    <label for="valor">Valor em reais (R$)</label>
    <input type="number" id="valor" name="valor" step="0.01" min="0" required />

    <label for="moeda">Converter para</label>
    <select id="moeda" name="moeda" required>
      <option value="dolar">Dólar (USD)</option>
      <option value="euro">Euro (EUR)</option>
      <option value="libra">Libra (GBP)</option>
    </select>

    <p class="taxas">Taxas fixas usadas: 1 USD = R$ 5,50 | 1 EUR = R$ 6,00 | 1 GBP = R$ 7,00</p>

    <button type="submit">Converter</button>
  </form>

  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valor = (float) ($_POST['valor'] ?? 0);
    $moeda = $_POST['moeda'] ?? '';

    $taxas = [
      'dolar' => 5.50,
      'euro' => 6.00,
      'libra' => 7.00,
    ];

    $nomes = [
      'dolar' => 'dólares (USD)',
      'euro' => 'euros (EUR)',
      'libra' => 'libras (GBP)',
    ];

    if (isset($taxas[$moeda])) {
      $convertido = $valor / $taxas[$moeda];
      $valorFormatado = number_format($valor, 2, ',', '.');
      $convertidoFormatado = number_format($convertido, 2, ',', '.');

      echo '<div class="resultado">';
      echo '<p>R$ ' . $valorFormatado . ' equivalem a <strong>' . $convertidoFormatado . ' ' . $nomes[$moeda] . '</strong>.</p>';
      echo '</div>';
    }
  }
  ?>
</body>

</html>
