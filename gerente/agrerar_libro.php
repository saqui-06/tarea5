<?php
session_start();
include('../config/conexion.php');
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 2) { 
    header("Location: ../index.php"); 
    exit(); 
}

if (isset($_POST['guardar'])) {
    $titulo = mysqli_real_escape_string($conexion, $_POST['title']);
    $autor = mysqli_real_escape_string($conexion, $_POST['author']);
    $cantidad = (int)$_POST['quantity'];

    $sql = "INSERT INTO books (title, author, quantity) VALUES ('$titulo', '$autor', '$cantidad')";
    if (mysqli_query($conexion, $sql)) {
        header("Location: index.php?msg=Libro Agregado");
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="../estilo/estilo.css">
    <title>Agregar Libro</title>
</head>
<body>
    <div class="container">
        <h2>Registrar Nuevo Libro</h2>
        <form method="POST">
            <input type="text" name="title" placeholder="Título del libro" required>
            <input type="text" name="author" placeholder="Autor" required>
            <input type="number" name="quantity" placeholder="Cantidad en stock" required>
            <div style="margin-top:15px;">
                <button type="submit" name="guardar" class="btn">Guardar en Catálogo</button>
                <a href="index.php" class="btn-logout">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>