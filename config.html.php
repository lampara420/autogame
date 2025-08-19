<?php
// Datos de conexión a la base de datos - ACTUALIZA ESTOS VALORES
$servername = "localhost"; // Normalmente es "localhost" si MySQL está en el mismo servidor
$username = "root";        // Cambia esto a tu usuario real de MySQL (a menudo "root" en entornos de desarrollo)
$password = "";            // Cambia esto a tu contraseña real (a menudo vacío en entornos de desarrollo locales)
$dbname = "sistema_registro"; // Nombre de tu base de datos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Establecer el conjunto de caracteres
$conn->set_charset("utf8");
?>