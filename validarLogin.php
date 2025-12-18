<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conexion = new mysqli("localhost", "root", "", "temas_mate");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$correo = $_POST['correo'];
$contraseña = $_POST['contraseña'];

$sql = "SELECT * FROM alumnos WHERE correos='$correo'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();

    if (password_verify($contraseña, $fila['contraseña'])) {
        header("Location: menu.html");
        exit;
    } else {
        echo "❌ Contraseña incorrecta<br>";
        echo "<a href='index.html'>Volver</a>";
    }
} else {
    echo "❌ Correo no registrado<br>";
    echo "<a href='index.html'>Volver</a>";
}
?>
