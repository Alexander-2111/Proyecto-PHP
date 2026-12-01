<?php
session_start();
if (isset($_SESSION["usuario-logged"])) {
    header("Location: index.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesion</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <section class="login">
        <h1><strong>Iniciar Sesion</strong></h1>
        <div class="contenedor-login">
            <form action="controllers/middleware.php" method="POST" class="form-login">
                <?php
                if ($_SERVER['REQUEST_METHOD'] == "GET" && isset($_GET["error"])) {
                    if ($_GET["error"] === "user-not-exist") {
                        echo "<p class='error'> Usuario no encontrado</p>";
                    } elseif ($_GET["error"] === "password-incorrect") {
                        echo "<p class='error'>Contraseña incorrecta</p>";
                    } else {
                        echo "<p class='error'>Acceso no permitido</p>";
                    }
                }
                ?>
                <div class="camp">
                    <label for="user">Usuario</label>
                    <input type="text" id="user" name="user" required>
                </div>
                <div class="camp">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="boton-ingresar">Ingresar</button>
            </form>
        </div>
    </section>
    <?php require "partials/footer.php"; ?>
</body>

</html>