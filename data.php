<?php
$peliculas = [
    ["id" => 1, "titulo" => "Iron Man", "universo" => "Marvel", "director" => "Jon Favreau", "anyo" => 2008, "duracion" => 126, "puntuacion" => 7.9, "disponible" => true, "imagen" => "./img/ironman.jpg", "sinopsis" => "El millonario Tony Stark construye una armadura de alta tecnología para combatir el mal.", "destacado"=> true],
    ["id" => 2, "titulo" => "The Dark Knight", "universo" => "DC", "director" => "Christopher Nolan", "anyo" => 2008, "duracion" => 152, "puntuacion" => 9.0, "disponible" => true, "imagen" => "./img/darkknight.jpg", "sinopsis" => "Batman se enfrenta a su mayor desafío psicológico y físico: el temible y caótico Joker.","destacado"=>false],
    ["id" => 3, "titulo" => "Avengers: Endgame", "universo" => "Marvel", "director" => "Anthony y Joe Russo", "anyo" => 2019, "duracion" => 181, "puntuacion" => 8.4, "disponible" => true, "imagen" => "./img/endgame.jpg", "sinopsis" => "Los Vengadores restantes deben encontrar la manera de deshacer las acciones de Thanos.","destacado"=> true],
    ["id" => 4, "titulo" => "Aquaman", "universo" => "DC", "director" => "James Wan", "anyo" => 2018, "duracion" => 143, "puntuacion" => 6.9, "disponible" => false, "imagen" => "./img/aquaman.jpg", "sinopsis" => "Arthur Curry descubre que es el legítimo heredero del reino submarino de Atlantis.","destacado"=>false],
    ["id" => 5, "titulo" => "Spider-Man: No Way Home", "universo" => "Marvel", "director" => "Jon Watts", "anyo" => 2021, "duracion" => 148, "puntuacion" => 8.2, "disponible" => true, "imagen" => "./img/spiderman.jpg", "sinopsis" => "Peter Parker acude a Doctor Strange para que el mundo olvide su identidad secreta.","destacado"=>true],
    ["id" => 6, "titulo" => "Wonder Woman", "universo" => "DC", "director" => "Patty Jenkins", "anyo" => 2017, "duracion" => 141, "puntuacion" => 7.4, "disponible" => false, "imagen" => "./img/wonderwoman.jpg", "sinopsis" => "Diana, princesa de las Amazonas, sale al mundo exterior para detener la Primera Guerra Mundial.","destacado"=>false],
    ["id" => 7, "titulo" => "Black Panther", "universo" => "Marvel", "director" => "Ryan Coogler", "anyo" => 2018, "duracion" => 134, "puntuacion" => 7.3, "disponible" => true, "imagen" => "./img/blackpanther.jpg", "sinopsis" => "T'Challa regresa a Wakanda para reclamar el trono, pero un viejo enemigo se interpone.","destacado"=>false],
    ["id" => 8, "titulo" => "Joker", "universo" => "DC", "director" => "Todd Phillips", "anyo" => 2019, "duracion" => 122, "puntuacion" => 8.4, "disponible" => true, "imagen" => "./img/joker.jpg", "sinopsis" => "En Gotham, un comediante ignorado por la sociedad desciende a la locura y el crimen.","destacado"=>true],
];
$filtroUniverso = "Marvel";
$usuarios = [
    ["username" => "admin", "password" => 'admin123', "role" => ROL_ADMIN],
    ["username" => "lucia", "password" => 'lucia123', "role" => ROL_USER],
    ["username" => "maria", "password" => 'maria123', "role" => ROL_USER],
];
?>