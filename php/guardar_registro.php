<?php
// Archivo: php/guardar_registro.php

$nombre_cl = $_POST['nombre_cl'];
$correo_cl = $_POST['correo_cl'];
$contrasena_cl = $_POST['contrasena_cl'];

include('conexion_db.php');

// Verificar si el correo ya existe
$consulta_verificar = "SELECT * FROM clientes WHERE correo_cl='$correo_cl'";
$resultado_verificar = mysqli_query($conexion, $consulta_verificar);

if(mysqli_num_rows($resultado_verificar) > 0) {
    // El correo ya existe
    header("location: register.php?error=1");
    exit();
}

// Insertar nuevo cliente
$consulta_insertar = "INSERT INTO clientes (nombre_cl, correo_cl, contrasena_cl) 
                       VALUES ('$nombre_cl', '$correo_cl', '$contrasena_cl')";

if(mysqli_query($conexion, $consulta_insertar)) {
    // Registro exitoso, iniciar sesión automáticamente
    session_start();
    $_SESSION['correo_cl'] = $correo_cl;
    $_SESSION['nombre_cl'] = $nombre_cl;
    header("location: home.php");
} else {
    // Error al insertar
    header("location: register.php?error=2");
}

mysqli_close($conexion);
?>