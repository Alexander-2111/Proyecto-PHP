<?php
session_start();
require "config.php";
require "data.php";
require "controllers/cards.php";

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    
</head>

<body>
    <?php require "partials/header.php"; ?>
    <main>
        <section class="portada">
            <h1>CINEXORA</h1>
            <p>Un catálogo pequeño de peliculas que merecen un fin de semana entero, para ambos gustos tanto de Marvel como de DC, pero aqui preferimos Marvel</p>
            <a class="boton" href="catalogo.php">Ver el catálogo completo →</a>
        </section>
        <section class="seccion">
            <h1>Destacado</h1>
            <div class="peliculas" id="catalogo">
                <?php foreach ($peliculas as $pelicula) {
                    if($pelicula["destacado"]===true){
                        pintarcard($pelicula);
                    }
                } ?>
            </div>
        </section>
    </main>
    <?php require "partials/footer.php"; ?>
</body>

</html>