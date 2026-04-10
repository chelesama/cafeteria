<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

// INSERTAR DATOS
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bebidas = trim($_POST['bebidas']);
    $precios = trim($_POST['precios']);
    $postres = trim($_POST['postres']);

    if (!empty($bebidas) && is_numeric($precios) && !empty($postres)) {
        $sql = "INSERT INTO productos (bebidas, precios, postres)
                VALUES ('$bebidas', '$precios', '$postres')";
        $conn->query($sql);
    } else {
        $error = "Datos inválidos";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel Cafetería</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">
    <h2>☕ Panel de la Cafetería</h2>

    <a href="logout.php" class="logout">Cerrar sesión</a>

    <form method="POST" class="formulario">
        <input type="text" name="bebidas" placeholder="Bebida" required>
        <input type="number" name="precios" placeholder="Precio" required>
        <input type="text" name="postres" placeholder="Postre" required>
        <button type="submit">Agregar</button>
    </form>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <h3>📋 Productos</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Bebida</th>
            <th>Precio</th>
            <th>Postre</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM productos");

        while($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['id_cafe']}</td>
                <td>{$row['bebidas']}</td>
                <td>$ {$row['precios']}</td>
                <td>{$row['postres']}</td>
            </tr>";
        }
        ?>
    </table>
</div>

</body>
</html>