<?php
session_start();
include('../config/conexion.php');
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 2) { 
    header("Location: ../index.php"); 
    exit(); 
}

$libros = mysqli_query($conexion, "SELECT * FROM books");
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="../estilo/estilo.css"></head>
<body>
    <div class="container">
        <h2>Gestión de Inventario (Bibliotecario)</h2>
        <div style="margin-bottom: 20px;">
            <a href="agregar_libro.php" class="btn">Agregar Nuevo Libro</a>
            <a href="../auth/logout.php" class="btn-logout" style="background:red; color:white; padding:5px 10px;">Cerrar Sesión</a>
        </div>

        <table>
            <tr><th>Título</th><th>Autor</th><th>Stock</th><th>Acciones</th></tr>
            <?php while($l = mysqli_fetch_assoc($libros)) { ?>
                <tr>
                    <td><?php echo $l['title']; ?></td>
                    <td><?php echo $l['author']; ?></td>
                    <td><?php echo $l['quantity']; ?></td>
                    <td>
                        <a href="editar_libro.php?id=<?php echo $l['id']; ?>" style="color:blue;">Editar Libro</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>