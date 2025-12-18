<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conexion = new mysqli("localhost", "root", "", "temas_mate");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$correo = $_POST['correo'] ?? '';
$opinion = $_POST['opinion'] ?? '';

if ($correo == '' || $opinion == '') {
    die("❌ Datos incompletos");
}

$sql = "INSERT INTO opinioness (correo, opinion) VALUES (?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ss", $correo, $opinion);

if ($stmt->execute()) {
    echo "✅ Opinión enviada correctamente<br>";
    echo "<a href='menu.html'>Volver al menú</a>";
} else {
    echo "❌ Error al guardar la opinión";
}

$stmt->close();
$conexion->close();
?>
