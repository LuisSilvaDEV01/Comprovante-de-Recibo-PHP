<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8" />
  <title>Comprovante de envio</title>
  <link href="ContatoEstilo.css" rel="stylesheet" media="all" />
  <style>
    .comprovante {
      font-family: Verdana, Tahoma, sans-serif;
      max-width: 500px;
      margin: 40px auto;
      padding: 20px;
      background-color: #CC3300;
      color: #FFFFFF;
    }

    .comprovante h1 {
      color: #66FFFF;
      text-shadow: 5px 5px 5px black;
      margin-left: 0;
    }

    .comprovante p {
      margin: 12px 0;
      line-height: 1.5;
    }

    .mensagem {
      background-color: #fff;
      color: #000;
      padding: 12px;
      border-radius: 5px;
      white-space: pre-wrap;
    }
  </style>
</head>

<body>
  <?php
  $nome = $_POST['nome'] ?? '';
  $fone = $_POST['fone'] ?? '';
  $email = $_POST['email'] ?? '';
  $mensagem = $_POST['mensagem'] ?? '';
  $dataHora = date('d/m/Y H:i:s');
  ?>

  <div class="comprovante">
    <h1>Comprovante de envio</h1>

    <p><strong>Data e horário do envio:</strong> <?php echo htmlspecialchars($dataHora); ?></p>
    <p><strong>Nome:</strong> <?php echo htmlspecialchars($nome); ?></p>

    <?php if ($fone !== ''): ?>
      <p><strong>Telefone:</strong> <?php echo htmlspecialchars($fone); ?></p>
    <?php endif; ?>

    <?php if ($email !== ''): ?>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
    <?php endif; ?>

    <p><strong>Mensagem enviada:</strong></p>
    <div class="mensagem"><?php echo nl2br(htmlspecialchars($mensagem)); ?></div>
  </div>
</body>

</html>
