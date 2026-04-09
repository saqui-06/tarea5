<?php
session_start();
include('../config/conexion.php');
// Seguridad: Solo Bibliotecario (2) o Admin (1)
if($_SESSION['role_id'] > 2) { header("Location: ../index.php"); }

// Lógica para agregar libro
if(isset($_POST['agregar'])) {
    $t = $_POST['title'];
    $a = $_POST['author'];
    $y = $_POST['year'];
    $g = $_POST['genre'];
    $q = $_POST['quantity'];
    
    $sql = "INSERT INTO books (title, author, year, genre, quantity) VALUES ('$t', '$a', '$y', '$g', '$q')";
    mysqli_query($conexion, $sql);
}

$libros = mysqli_query($conexion, "SELECT * FROM books");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../estilo/estilo.css">
    <title>Catálogo de Libros</title>
</head>
<body>
    <div class="container">
        <div class="navbar"><a href="index.php">Panel Principal</a></div>
        <h2>Agregar Nuevo Libro</h2>
        <form method="POST">
            <input type="text" name="title" placeholder="Título" required>
            <input type="text" name="author" placeholder="Autor" required>
            <input type="number" name="year" placeholder="Año">
            <input type="text" name="genre" placeholder="Género">
            <input type="number" name="quantity" placeholder="Cantidad" required>
            <button type="submit" name="agregar">Añadir al Catálogo</button>
        </form>

        <h2>Inventario de Libros</h2>
        <?php while($l = mysqli_fetch_assoc($libros)) { ?>
            <p>
                <strong><?php echo $l['title']; ?></strong> - <?php echo $l['author']; ?> 
                (Disponibles: <?php echo $l['quantity']; ?>)
                <a href="editar_libro.php?id=<?php echo $l['id']; ?>" style="background:#ed8936">Editar</a>
            </p>
        <?php } ?>
    </div>
</body>
</html>