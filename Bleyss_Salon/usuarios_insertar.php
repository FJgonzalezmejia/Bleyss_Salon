<?php
$conexion = mysqli_connect("localhost", "root", "", "salonbleyss");

// Recibimos los datos del formulario
$nombre   = $_POST['nombre_user'];
$email    = $_POST['email_user'];
$pass     = $_POST['password']; // En un sistema real usarías password_hash
$rol      = $_POST['rol'];
$estado   = 1; // Definimos el estado como activo por defecto

// SQL usando los nombres exactos de tu tabla Usuarios
$sql = "INSERT INTO Usuarios (Nombre_user, Email_user, Password, Rol, Estado, Fecha_creacion_user) 
        VALUES ('$nombre', '$email', '$pass', '$rol', '$estado', NOW())";

if (mysqli_query($conexion, $sql)) {
    // Si funciona, regresa a la lista
    header("Location: usuarios_forms_lista.php");
} else {
    echo "Error al registrar: " . mysqli_error($conexion);
}

mysqli_close($conexion);
?>