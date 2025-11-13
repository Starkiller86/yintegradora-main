<?php
// Archivo: php/validar.php

$correo_cl = $_POST['correo_cl'];
$contrasena_cl = $_POST['contrasena_cl'];

session_start();

include('conexion_db.php');

$consulta = "SELECT * FROM clientes WHERE correo_cl='$correo_cl' AND contrasena_cl='$contrasena_cl'";
$resultado = mysqli_query($conexion, $consulta);

$filas = mysqli_num_rows($resultado);

if($filas) {
    // Obtener los datos del usuario
    $usuario = mysqli_fetch_assoc($resultado);
    
    // Guardar en sesión
    $_SESSION['correo_cl'] = $correo_cl;
    $_SESSION['nombre_cl'] = $usuario['nombre_cl'];
    $_SESSION['id_cl'] = $usuario['id_cl'];
    $_SESSION['tipo_usu'] = $usuario['tipo_usu'];
    
    // Validar el tipo de usuario
    if ($usuario['tipo_usu'] == 1) {
        header("location: home.php");
    } else {
        header("location: homeOrg.php");
    }
    exit();
    
} else {
    header("location: login.php?error=1");
    exit();
}

mysqli_free_result($resultado);
mysqli_close($conexion);
?>