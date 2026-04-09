<?php
session_start();
include('../config/conexion.php');

$email = mysqli_real_escape_string($conexion, $_POST['email']);
$password = mysqli_real_escape_string($conexion, $_POST['password']);

$query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
$resultado = mysqli_query($conexion, $query);

if ($usuario = mysqli_fetch_assoc($resultado)) {
    // IMPORTANTE: Guardamos los datos en la sesión
    $_SESSION['user_id'] = $usuario['id'];
    $_SESSION['username'] = $usuario['username'];
    $_SESSION['role_id'] = (int)$usuario['role_id']; // Forzamos a que sea un número

    // Redirección según el rol
    if ($_SESSION['role_id'] === 1) {
        header("Location: ../admin/index.php");
    } else if ($_SESSION['role_id'] === 2) {
        header("Location: ../gerente/index.php");
    } else if ($_SESSION['role_id'] === 3) {
        header("Location: ../miembro/index.php");
    }
    exit();
} else {
    header("Location: ../index.php?error=credenciales_incorrectas");
    exit();
}