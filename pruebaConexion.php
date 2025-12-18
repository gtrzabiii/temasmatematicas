<?php
echo "PHP SI SE ESTA EJECUTANDO<br>";

$conexion = new mysqli("localhost", "root", "", "temas_mate");

if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}

echo "✅ Conexión correcta";
?>
