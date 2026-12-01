<?php
require "config.php";
session_start();
require "data.php";
require_once "controllers/cards.php";

if (!isset($_SESSION["usuario-logged"])) {
    header("Location: login.php");
    exit();
}
if ($_SESSION["rol"] != ROL_ADMIN) {
    header("Location: dashboard.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = $_POST['titulo'];
    $universo = $_POST['universo'];
    $director = $_POST['director'];
    $anyo = $_POST['anyo'];
    $duracion = $_POST['duracion'];
    $puntuacion = $_POST['puntuacion'];
    $disponible = isset($_POST['disponible']);

    $nuevaPelicula = [
        "id" => count($peliculas) + 1,
        "titulo" => $titulo,
        "universo" => $universo,
        "director" => $director,
        "anyo" => $anyo,
        "duracion" => $duracion,
        "puntuacion" => $puntuacion,
        "disponible" => $disponible,
        "imagen" => "./img/doomsday.jpg",
        "sinopsis" => "Película agregada desde el formulario."

    ];
    $peliculas[] = $nuevaPelicula;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar peli - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require "partials/header.php"; ?>
    <section>
        <h2>Agrega una nueva película a la cartelera</h2>
        <div class="contenedor-formulario">
            <form action="" method="POST" class="formulario-pelicula" id="agp">
                <div class="campo">
                    <label for="titulo">Título</label>
                    <input type="text" id="titulo" name="titulo" placeholder="Ej: Vengadores" required>
                </div>
                <div class="campo">
                    <label for="universo">Universo</label>
                    <select id="universo" name="universo" required>
                        <option value="">Selecciona un universo...</option>
                        <option value="Marvel">Marvel</option>
                        <option value="DC">DC</option>
                    </select>
                </div>
                <div class="campo">
                    <label for="director">Director</label>
                    <input type="text" id="director" name="director" placeholder="Nombre del director" required>
                </div>
                <div class="fila-campos">
                    <div class="campo campo-mitad">
                        <label for="anyo">Año</label>
                        <input type="number" id="anyo" name="anyo" placeholder="Ej: 2023" min="1901" max="2026"
                            required>
                    </div>
                    <div class="campo campo-mitad">
                        <label for="duracion">Duración</label>
                        <input type="number" id="duracion" name="duracion" placeholder="Ej: 120" min="60" max="200"
                            required>
                    </div>
                </div>
                <div class="campo">
                    <label for="puntuacion">Puntuación</label>
                    <input type="number" id="puntuacion" name="puntuacion" min="0" max="10" step="0.1"
                        placeholder="Ej: 8.5" required>
                </div>
                <div class="campo">
                    <label for="imagen">Póster de la película</label>
                    <input type="file" id="imagen" name="imagen">
                </div>
                <div class="campo-check">
                    <input type="checkbox" id="disponible" name="disponible" checked>
                    <label for="disponible">Película destacada</label>
                </div>
                <button type="submit" class="boton-reproducir">Guardar Película</button>
            </form>
        </div>
    </section>
    <?php if (isset($nuevaPelicula)): ?>
        <section>
            <h2>Peliculas agregadas</h2>
            <div class="peliculas">
                <?php pintarcard($nuevaPelicula); ?>
            </div>
        </section>
    <?php endif; ?>
    <?php require "partials/footer.php"; ?>
</body>

</html>