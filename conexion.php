<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "pwapractica5";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error crítico de conexión: " . $conn->connect_error);
}

// Asegurar soporte completo de caracteres y eñes
$conn->set_charset("utf8mb4");
?>