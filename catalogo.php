<?php

require_once "config.php";
session_start();
require_once "data.php";
require_once "controllers/cards.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
</head>

<body>
    <?php require_once "partials/header.php"; ?>
    <main>
        <section>
            <h1>Catalogo Completo</h1>
            <div class="peliculas" id="catalogo">
                <?php foreach ($peliculas as $pelicula) {
                    pintarcard($pelicula);
                } ?>
            </div>
        </section>
        <section>
            <h1>Marvel</h1>
            <div class="peliculas" id="catalogo-marvel">
                <?php foreach ($peliculas as $pelicula) {
                    if ($pelicula["universo"] == $filtroUniverso) {
                        pintarcard($pelicula);
                    }
                } ?>
            </div>
        </section>
    </main>
    <?php require "partials/footer.php"; ?>
</body>

</html>