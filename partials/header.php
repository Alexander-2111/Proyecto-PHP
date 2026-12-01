
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
</head>

<body>
    <header class="cabecera">
        <a href="index.php">
            <img src="./img/logo2.png" alt="Logo CINEXORA" class="logo-img" id="Inicio">
        </a>
        <?php include "nav.php"; ?>
        <div class="buscador">
            <form action="" method="GET">
                <input name="search" type="text" placeholder="Buscar películas...">
            </form>
        </div>
    </header>
</body>

</html>