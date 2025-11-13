<?php
// Archivo: php/logout.php
session_start();

// Destruir todas las variables de sesión
session_unset();

// Destruir la sesión
session_destroy();

// Redirigir a la página de inicio
header("location: ../index.html");
exit();
?>