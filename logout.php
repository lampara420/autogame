<!-- logout.php - Script para cerrar sesión -->
<?php
session_start();

// Vaciar todas las variables de sesión
$_SESSION = array();

// Destruir la sesión
session_destroy();

// Redirigir a la página de inicio
header("location: /PROYECTO DE GRADO 11-7/INDEX/indexx.html");
exit;
?>
