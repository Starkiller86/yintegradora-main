<?php
// Archivo: php/conexion_db.php

// Configuración de la base de datos
$host = "localhost";
$usuario = "root";
$password = ""; // Déjalo vacío si no tienes contraseña
$base_datos = "db_integradora";
$puerto = "3306";

// Crear conexión con mysqli
$conexion = new mysqli($host, $usuario, $password, $base_datos, $puerto);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Establecer charset UTF-8
$conexion->set_charset("utf8");

// Opcional: Mostrar mensaje de éxito (comentar en producción)
// echo "Conexión exitosa a la base de datos";
?>