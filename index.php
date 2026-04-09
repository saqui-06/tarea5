<?php
session_start();
if(isset($_SESSION['role_id'])) {
    // Si ya hay sesión, redirigir según el rol
    switch ($_SESSION['role_id']) {
        case 1: header("Location: admin/index.php"); break;
        case 2: header("Location: gerente/index.php"); break;
        case 3: header("Location: miembro/index.php"); break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="../estilo/estilo.css">
    <meta charset="UTF-8">
    <title>Biblioteca Online - Login</title>
    <link rel="stylesheet" href="estilo/estilo.css">
</head>
<body class="login-page">
    <div class="container login-container">
        <h1>Biblioteca Online</h1>
        <form action="auth/validar.php" method="POST">
            <input type="email" name="email" placeholder="Correo electrónico" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Ingresar</button>
        </form>
    </div>
</body>
</html>