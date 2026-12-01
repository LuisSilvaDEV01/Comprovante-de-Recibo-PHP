<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8" />
  <title>Contador de Caracteres e Palavras</title>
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
      max-width: 520px;
      border: 1px solid #ccc;
    }

    label {
      display: block;
      margin-top: 12px;
      font-weight: bold;
    }

    textarea {
      width: 100%;
      height: 140px;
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

    .resultado ul {
      padding-left: 20px;
    }
  </style>
</head>

<body>
  <h1>Contador de Caracteres e Palavras</h1>

  <form method="post" action="">
    <label for="texto">Digite o texto</label>
    <textarea id="texto" name="texto" required></textarea>

    <button type="submit">Analisar texto</button>
  </form>

  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $texto = $_POST['texto'] ?? '';

    // Caracteres com espaços
    $comEspacos = mb_strlen($texto);

    // Caracteres sem espaços
    $semEspacos = mb_strlen(str_replace(' ', '', $texto));

    // Quantidade de palavras (funciona melhor com acentos em português)
    $palavrasArray = preg_split('/\s+/u', trim($texto), -1, PREG_SPLIT_NO_EMPTY);
    $qtdPalavras = count($palavrasArray);

    echo '<div class="resultado">';
    echo '<p><strong>Resultado da análise:</strong></p>';
    echo '<ul>';
    echo '<li>Caracteres (com espaços): ' . $comEspacos . '</li>';
    echo '<li>Caracteres (sem espaços): ' . $semEspacos . '</li>';
    echo '<li>Quantidade de palavras: ' . $qtdPalavras . '</li>';
    echo '</ul>';
    echo '</div>';
  }
  ?>
</body>

</html>
