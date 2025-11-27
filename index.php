<?php
   
    $nome = "Guilhermy🤑";
     $links = [
    "Honda" => "https://www.honda.com.br/motos/adventure/big-trail/crf-1100l-africa-twin/" ,
    "WhatsApp"  => "https://web.whatsapp.com/",
    "Objeto" => "https://72334.cdn.simplo7.net/static/72334/sku/pesca-carretilhas-carretilha-de-pesca-shimano-curado-bfs-xg-8-rolamentos-8-2-1-esq-dir-1664148341798.png" ,
    "Música do Momento" => "https://youtu.be/2LQSFLTiwS8?si=eESvBGwN1z5U8I8A"
    ];
    $bio = "Eu me chamo Guilhermy e sonho em ter uma Africa Twin.";
    $imagem = "https://i.pinimg.com/1200x/b7/f7/f1/b7f7f18a0a70aeb216b11a400394bc87.jpg"
?>
   <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BioLink de <?php echo $nome; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <img width=300, height=310, src="<?php echo $imagem; ?>" alt="Foto de Perfil" class="avatar">
        <h1> <?php echo $nome; ?> </h1>
        <p> <?php echo $bio; ?> </p>
        <div class="lista-links"></div>
            <?php
            foreach  ($links as $texto => $url) {
                $classe_extra = "";

                if ($url == "https://www.honda.com.br/motos/adventure/big-trail/crf-1100l-africa-twin/"){
                $classe_extra = "destaque";
                };

                echo "<a href='$url' class='btn $classe_extra' target='_blank'>
                        $texto
                      </a>";
            }
            ?>
    </div>
</body>
</html>

