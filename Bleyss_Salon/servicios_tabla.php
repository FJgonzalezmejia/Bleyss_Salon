<?php
// Forzar errores para debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conexion = mysqli_connect("localhost", "root", "", "salonbleyss");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Usamos * para que no falle si un nombre de columna está mal escrito
$query = "SELECT * FROM Servicio";
$resultado = mysqli_query($conexion, $query);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}
?>