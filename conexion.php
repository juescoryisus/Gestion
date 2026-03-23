<?php
$host = "localhost";
$usuario = "root";
$password = ""; // XAMPP por defecto sin contraseña
$base_datos = "gestion_accesos";

$conn = new mysqli($host, $usuario, $password, $base_datos);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Opcional (recomendado)
$conn->set_charset("utf8");
?>