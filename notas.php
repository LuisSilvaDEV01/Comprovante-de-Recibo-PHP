<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8" />
  <title>Analisador de Notas</title>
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

    input {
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

    .aprovado {
      color: #0a7a0a;
      font-weight: bold;
    }

    .recuperacao {
      color: #b36b00;
      font-weight: bold;
    }

    .reprovado {
      color: #b00000;
      font-weight: bold;
    }
  </style>
</head>

<body>
  <h1>Analisador de Notas</h1>

  <form method="post" action="">
    <label for="nota1">Nota 1</label>
    <input type="number" id="nota1" name="nota1" step="0.1" min="0" max="10" required />

    <label for="nota2">Nota 2</label>
    <input type="number" id="nota2" name="nota2" step="0.1" min="0" max="10" required />

    <label for="nota3">Nota 3</label>
    <input type="number" id="nota3" name="nota3" step="0.1" min="0" max="10" required />

    <button type="submit">Calcular média</button>
  </form>

  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nota1 = (float) ($_POST['nota1'] ?? 0);
    $nota2 = (float) ($_POST['nota2'] ?? 0);
    $nota3 = (float) ($_POST['nota3'] ?? 0);
    $media = ($nota1 + $nota2 + $nota3) / 3;
    $mediaFormatada = number_format($media, 1, ',', '.');

    if ($media >= 6) {
      $status = 'aprovado';
      $classe = 'aprovado';
    } elseif ($media >= 4) {
      $status = 'em recuperação';
      $classe = 'recuperacao';
    } else {
      $status = 'reprovado';
      $classe = 'reprovado';
    }

    echo '<div class="resultado">';
    echo '<p>Média: <strong>' . $mediaFormatada . '</strong></p>';
    echo '<p>Situação: <span class="' . $classe . '">' . $status . '</span></p>';
    echo '</div>';
  }
  ?>
</body>

</html>
