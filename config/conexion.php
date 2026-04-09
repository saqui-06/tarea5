<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "biblioteca_db"; // Cambiado a la base de datos de biblioteca

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>