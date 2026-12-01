<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8" />
  <title>Verificador de Idade</title>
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
  </style>
</head>

<body>
  <h1>Verificador de Idade</h1>

  <form method="post" action="">
    <label for="nome">Nome</label>
    <input type="text" id="nome" name="nome" required />

    <label for="ano">Ano de nascimento</label>
    <input type="number" id="ano" name="ano" min="1900" max="<?php echo date('Y'); ?>" required />

    <button type="submit">Calcular idade</button>
  </form>

  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $anoNascimento = (int) ($_POST['ano'] ?? 0);
    $anoAtual = (int) date('Y');
    $idade = $anoAtual - $anoNascimento;

    if ($idade >= 18) {
      $mensagem = htmlspecialchars($nome) . " tem {$idade} anos e é maior de idade.";
    } else {
      $mensagem = htmlspecialchars($nome) . " tem {$idade} anos e é menor de idade.";
    }

    echo '<div class="resultado"><p>' . $mensagem . '</p></div>';
  }
  ?>
</body>

</html>
