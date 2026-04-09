<?php
session_start();
include('../config/conexion.php');
if($_SESSION['role_id'] != 1) { header("Location: ../index.php"); }

$query = "SELECT t.id, u.username, b.title, t.date_of_issue, t.date_of_return 
          FROM transactions t 
          JOIN users u ON t.user_id = u.id 
          JOIN books b ON t.book_id = b.id";
$resultado = mysqli_query($conexion, $query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../estilo/estilo.css">
    <title>Reporte de Préstamos</title>
</head>
<body>
    <div class="container">
        <div class="navbar"><a href="index.php">Volver</a></div>
        <h2>Historial Global de Préstamos</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Lector</th>
                <th>Libro</th>
                <th>Fecha Salida</th>
                <th>Estado</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($resultado)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['date_of_issue']; ?></td>
                <td><?php echo ($row['date_of_return']) ? "Devuelto" : "En préstamo"; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>