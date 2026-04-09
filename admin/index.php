<?php
session_start();
include('../config/conexion.php');

// Seguridad: Si no es admin, lo mandamos fuera
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php?error=no_eres_admin");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador</title>
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>
<body>
    <div class="container">
        <h1>Bienvenido, <?php echo $_SESSION['username']; ?> (Administrador)</h1>
        
        <div class="menu-admin">
            <h3>Opciones Disponibles:</h3>
            <ul>
                <li><a href="crear_usuario.php">Crear y Asignar Roles</a></li>
                <li><a href="usuarios_gestion.php">Eliminar Usuarios</a></li>
                <li><a href="transacciones.php">Ver Transacciones de Libros</a></li>
            </ul>
        </div>

        <hr>
        <a href="../auth/logout.php" class="btn-logout">Cerrar Sesión Segura</a>
    </div>
</body>
</html>