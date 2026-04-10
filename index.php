<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contra = $_POST['contra'];

    $sql = "SELECT * FROM `datos-usuario` WHERE usuario='$usuario' AND contra='$contra'";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows > 0) {
        $_SESSION['usuario'] = $usuario;
        header("Location: dashboard.php");
    } else {
        $error = "Datos incorrectos";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cafetería Login</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="login-container">
    <h2>☕ Bienvenida a tu Cafetería</h2>

    <form method="POST">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="contra" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
</div>

</body>
</html>