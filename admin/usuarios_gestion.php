<?php
session_start();
include('../config/conexion.php');

// Seguridad: Solo Admin (Rol 1)
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php");
    exit();
}

// Lógica para eliminar
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    mysqli_query($conexion, "DELETE FROM users WHERE id = '$id'");
    header("Location: usuarios_gestion.php?msg=Eliminado");
}

$usuarios = mysqli_query($conexion, "SELECT u.id, u.username, u.email, r.name as rol FROM users u JOIN roles r ON u.role_id = r.id");
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="../estilo/estilo.css"></head>
<body>
    <div class="container">
        <h2>Gestión de Usuarios</h2>
        <a href="index.php">Volver al Panel</a>
        <table>
            <tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Acción</th></tr>
            <?php while($u = mysqli_fetch_assoc($usuarios)) { ?>
                <tr>
                    <td><?php echo $u['username']; ?></td>
                    <td><?php echo $u['email']; ?></td>
                    <td><?php echo $u['rol']; ?></td>
                    <td><a href="usuarios_gestion.php?eliminar=<?php echo $u['id']; ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>