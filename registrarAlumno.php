<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conexion = new mysqli("localhost", "root", "", "temas_mate");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$nombre     = $_POST['nombre'] ?? '';
$apellido   = $_POST['apellidos'] ?? '';
$correo     = $_POST['correo'] ?? '';
$contraseña = $_POST['contraseña'] ?? '';
$edad       = $_POST['edad'] ?? '';
$genero     = $_POST['genero'] ?? '';
$grado      = $_POST['grado'] ?? '';
$grupo      = $_POST['grupo'] ?? '';
$telefono   = $_POST['telefono'] ?? '';
$direccion  = $_POST['direccion'] ?? '';

if ($nombre=='' || $apellido=='' || $correo=='' || $contraseña=='') {
    die("❌ Datos incompletos");
}

$verificar = "SELECT id FROM alumnos WHERE correos = ?";
$stmt = $conexion->prepare($verificar);
$stmt->bind_param("s", $correo);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "❌ El correo ya está registrado<br>";
    echo "<a href='registro.html'>Volver</a>";
    exit;
}

$hash = password_hash($contraseña, PASSWORD_DEFAULT);

$sql = "INSERT INTO alumnos 
(nombre, apellido, correos, contraseña, edad, genero, grado, grupo, telefono, direccion)
VALUES (?,?,?,?,?,?,?,?,?,?)";

$stmt = $conexion->prepare($sql);
$stmt->bind_param(
    "ssssisssss",
    $nombre,
    $apellido,
    $correo,
    $hash,
    $edad,
    $genero,
    $grado,
    $grupo,
    $telefono,
    $direccion
);

if ($stmt->execute()) {
    echo "✅ Registro exitoso<br>";
    echo "<a href='index.html'>Ir al login</a>";
} else {
    echo "❌ Error al registrar";
}

$stmt->close();
$conexion->close();
?>
