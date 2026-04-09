<?php
session_start();
include('../config/conexion.php');
if($_SESSION['role_id'] != 1) { header("Location: ../index.php"); exit(); }

if (isset($_POST['crear'])) {
    $user = mysqli_real_escape_string($conexion, $_POST['username']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $pass = $_POST['password'];
    $role = $_POST['role_id'];

    $sql = "INSERT INTO users (username, email, password, role_id) VALUES ('$user', '$email', '$pass', '$role')";
    if(mysqli_query($conexion, $sql)) {
        header("Location: index.php?msg=Usuario Creado");
    }
}
$roles = mysqli_query($conexion, "SELECT * FROM roles");
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="../estilo/estilo.css"></head>
<body>
    <h2>Registrar y Asignar Rol</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Nombre Usuario" required>
        <input type="email" name="email" placeholder="Correo" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <select name="role_id">
            <?php while($r = mysqli_fetch_assoc($roles)) { ?>
                <option value="<?php echo $r['id']; ?>"><?php echo $r['name']; ?></option>
            <?php } ?>
        </select>
        <button type="submit" name="crear">Guardar Usuario</button>
    </form>
</body>
</html>