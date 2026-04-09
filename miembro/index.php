<?php
session_start();
include('../config/conexion.php');

// Seguridad: Solo el rol Lector (3) puede acceder
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Lógica para solicitar un libro
if (isset($_GET['solicitar'])) {
    $book_id = $_GET['solicitar'];
    $fecha = date('Y-m-d');
    
    // Insertar en la tabla transactions
    $sql_req = "INSERT INTO transactions (user_id, book_id, date_of_issue) VALUES ('$user_id', '$book_id', '$fecha')";
    if (mysqli_query($conexion, $sql_req)) {
        // Reducir stock en la tabla books
        mysqli_query($conexion, "UPDATE books SET quantity = quantity - 1 WHERE id = '$book_id'");
        header("Location: index.php?msg=Solicitud enviada");
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="../estilo/estilo.css">
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../estilo/estilo.css">
    <title>Mi Perfil de Lector</title>
</head>
<body>
    <div class="container">
        <header style="display: flex; justify-content: space-between; align-items: center;">
            <h1>Bienvenido, <?php echo $_SESSION['username']; ?></h1>
            <a href="../auth/logout.php" class="btn-logout" style="color:red; font-weight:bold;">Cerrar Sesión</a>
        </header>

        <hr>

        <section>
            <h2>Explorar Catálogo</h2>
            <div class="grid-libros">
                <?php
                // Solo mostrar libros con stock disponible
                $libros = mysqli_query($conexion, "SELECT * FROM books WHERE quantity > 0");
                while ($l = mysqli_fetch_assoc($libros)) {
                ?>
                    <div class="card" style="border:1px solid #ddd; padding:10px; margin-bottom:10px;">
                        <strong><?php echo $l['title']; ?></strong> - <?php echo $l['author']; ?><br>
                        <small>Año: <?php echo $l['year']; ?> | Disponibles: <?php echo $l['quantity']; ?></small><br>
                        <a href="index.php?solicitar=<?php echo $l['id']; ?>" class="btn-solicitar">Solicitar Libro</a>
                    </div>
                <?php } ?>
            </div>
        </section>

        <hr>

        <section>
            <h2>Mis Solicitudes y Préstamos</h2>
            <table border="1" width="100%" style="text-align:left;">
                <thead>
                    <tr>
                        <th>Libro</th>
                        <th>Fecha de Solicitud</th>
                        <th>Fecha de Devolución</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Consultar transacciones del usuario actual
                    $mis_trans = mysqli_query($conexion, "SELECT b.title, t.date_of_issue, t.date_of_return 
                                                         FROM transactions t 
                                                         JOIN books b ON t.book_id = b.id 
                                                         WHERE t.user_id = '$user_id'");
                    
                    if (mysqli_num_rows($mis_trans) > 0) {
                        while ($t = mysqli_fetch_assoc($mis_trans)) {
                            $estado = ($t['date_of_return']) ? "Devuelto" : "En posesión";
                    ?>
                        <tr>
                            <td><?php echo $t['title']; ?></td>
                            <td><?php echo $t['date_of_issue']; ?></td>
                            <td><?php echo $t['date_of_return'] ? $t['date_of_return'] : 'Pendiente'; ?></td>
                            <td><strong><?php echo $estado; ?></strong></td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='4'>Aún no has solicitado libros.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>