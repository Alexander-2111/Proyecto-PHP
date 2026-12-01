<?php
$logueado = isset($_SESSION["usuario-logged"]);
$rol = "";
if ($logueado) {
    $rol = $_SESSION["rol"];
}
$enlaces = [
    ["nombre" => "Inicio", "url" => "index.php", "acceso" => "todos"],
    ["nombre" => "Películas", "url" => "catalogo.php", "acceso" => "todos"],
    ["nombre" => "Dashboard", "url" => "dashboard.php", "acceso" => "logueado"],
    ["nombre" => "Agregar Película", "url" => "add_item.php", "acceso" => "admin"],
    ["nombre" => "Iniciar sesión", "url" => "login.php", "acceso" => "invitado"],
    ["nombre" => "Cerrar sesión", "url" => "controllers/logout.php", "acceso" => "logueado"],
];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <nav id="nav">
        <ul>
            <?php foreach ($enlaces as $enlace): ?>
                <?php
                $mostrar = false;
                if ($enlace["acceso"] == "todos") {
                    $mostrar = true;
                } elseif ($enlace["acceso"] == "invitado" && !$logueado) {
                    $mostrar = true;
                } elseif ($enlace["acceso"] == "logueado" && $logueado) {
                    $mostrar = true;
                } elseif ($enlace["acceso"] == "admin" && $rol == ROL_ADMIN) {
                    $mostrar = true;
                }
                ?>
                <?php if ($mostrar): ?>
                    <li><a href="<?php echo $enlace['url']; ?>"><?php echo $enlace['nombre']; ?></a></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </nav>
</body>

</html>