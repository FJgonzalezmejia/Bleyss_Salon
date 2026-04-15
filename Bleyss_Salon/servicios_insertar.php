<?php
// 1. Conexión a la base de datos
include("conexion.php");

// 2. Verificar que los datos vengan por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Capturamos los datos del formulario
    // Usamos real_escape_string para evitar errores por comillas simples o caracteres especiales
    $nombre   = mysqli_real_escape_string($conexion, $_POST['nombre_servicio']);
    $desc     = mysqli_real_escape_string($conexion, $_POST['descrip_servicio']);
    $duracion = mysqli_real_escape_string($conexion, $_POST['duracion_min']);
    $precio   = mysqli_real_escape_string($conexion, $_POST['precio_aprox']);
    $estado   = 1; // Por defecto el servicio entra como Activo

    /* IMPORTANTE: 
       Si el error anterior de "Unknown column" persiste, cambia 'Precio_aprox' 
       por el nombre real de tu columna en la línea de abajo.
    */
    $sql = "INSERT INTO Servicio (Nombre_servicio, Drescrip_servicio, Duracion_min, Precio_aprox, Estado) 
            VALUES ('$nombre', '$desc', '$duracion', '$precio', '$estado')";

    // 3. Ejecutar y verificar
if (mysqli_query($conexion, $sql)) {
    // Si funciona, regresa a la lista
    header("Location: servicios_forms_lista.php");
} else {
    echo "Error al registrar: " . mysqli_error($conexion);
}
}
mysqli_close($conexion);
?>