<?php
require_once "config.php";
session_start();
require_once "data.php";

if (!isset($_SESSION["usuario-logged"])) {
    header("Location: login.php");
    exit;
}
$username = $_SESSION["usuario-logged"];
$role     = $_SESSION["rol"];
$esAdmin  = $role === ROL_ADMIN;
$total    = count($peliculas);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php require_once "partials/header.php"; ?>
    <main>
        <section>
            <h1>Bienvenido <?= $username ?></h1>
            <p>Has ingresado con el rol de <?= $role ?></p>
            <div class="dato">
                <span class="dato-numero"><?= $total ?></span>
                <span class="dato-texto">peliculas en el catálogo</span>
            </div>
            <?php if ($esAdmin): ?>
                <a class="boton" href="add_item.php">Añadir una pelicula</a>
            <?php endif; ?>
        </section>
    </main>
    <?php require "partials/footer.php"; ?>
</body>

</html>