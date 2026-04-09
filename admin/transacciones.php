<?php
session_start();
include('../config/conexion.php');

if ($_SESSION['role_id'] != 1) { header("Location: ../index.php"); exit(); }

$sql = "SELECT t.id, u.username, b.title, t.date_of_issue, t.date_of_return 
        FROM transactions t 
        JOIN users u ON t.user_id = u.id 
        JOIN books b ON t.book_id = b.id";
$res = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="../estilo/estilo.css"></head>
<body>
    <div class="container">
        <h2>Historial Global de Libros</h2>
        <a href="index.php">Volver al Panel</a>
        <table>
            <tr><th>Lector</th><th>Libro</th><th>Fecha Préstamo</th><th>Estado</th></tr>
            <?php while($row = mysqli_fetch_assoc($res)) { ?>
                <tr>
                    <td><?php echo $row['username']; ?></td>
                    <td><?php echo $row['title']; ?></td>
                    <td><?php echo $row['date_of_issue']; ?></td>
                    <td><?php echo ($row['date_of_return']) ? "Devuelto" : "Pendiente"; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>