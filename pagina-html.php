<?php
$faculdade = "Fatec Jahu";

?>
<!--JAMAIS REALIZE ECHO ANTES DO <!DOCTYPE html-->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML + PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h1>php+html</h1>
<a href="https://fatecjahu.edu.br/" target="_blank" class="btn btn-primary"></button>
    <?php echo $faculdade;?></a>

    <?php
        $local = "Rua Frei Galvão, s/n - Jaú-SP";
        $foto = "https://fatecjahu.edu.br/wp-content/uploads/2025/03/fotosite.png";
        $telefone = "(14) 3524-8000";
        $email = "contato@fatecjahu.edu.br";
        $html = "<div class='alert alert-info mx-5' role='alert'>
  A simple info alert—check it out!
</div>";
        echo $html;

    ?>
    <div class="card" style="width: 18rem;">
  <img src="<?= $foto ?>" class="card-img-top" alt="<?php echo $faculdade;?>";> 
  <div class="card-body">
    <h5 class="card-title"><?=$faculdade?></h5>
    <p class="card-text"><?=$local?></p>
    <p class="card-text">Telefone:
        <a href="tel:<?= $telefone ?>"><?=$telefone?></a></p>
    <p class="card-text">Email:
    <a href="tel:<?= $email ?>"><?=$email?></a>
    </p>

    <a href="https://fatecjahu.edu.br/" class="btn btn-primary">IR PARA O SITE</a>
  </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>