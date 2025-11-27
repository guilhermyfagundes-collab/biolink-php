<?php

    $nome = "Guilhermy🤑";
    $bio = "Eu me chamo Guilhermy e sonho em ter uma Africa Twin.";
    $imagem = "https://i.pinimg.com/1200x/b7/f7/f1/b7f7f18a0a70aeb216b11a400394bc87.jpg"; 
?>
   <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BioLink de <?php echo $nome; ?></title>

</head>
<body>
    <div class="container">
        <img src="<?php echo $imagem; ?>" alt="Foto de Perfil" class="avatar">

        <h1> <?php echo $nome; ?> </h1>
        <p> <?php echo $bio; ?> </p>

        <div class="lista-links"></div>
    </div>
</body>
</html>
