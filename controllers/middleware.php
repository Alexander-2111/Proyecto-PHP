<?php
require_once "../config.php";
session_start();
require_once "../data.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php?error=403");
    exit();
}

$user = $_POST["user"];
$password = $_POST["password"];

foreach ($usuarios as $u) {
    if ($u["username"] === $user) {
        if ($u["password"] === $password) {
            $_SESSION["usuario-logged"] = $u["username"];
            $_SESSION["rol"] = $u["role"];
            header("Location: ../dashboard.php");
            exit();
        }
        header("Location: ../login.php?error=password-incorrect");
        exit();
    }
}
header("Location: ../login.php?error=user-not-exist");
exit();