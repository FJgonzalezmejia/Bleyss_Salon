<?php
$conexion = mysqli_connect("localhost", "root", "", "salonbleyss");

$query = "SELECT idUsuarios, Nombre_user, Email_user, Rol, Estado FROM Usuarios;";

$resultado = mysqli_query($conexion, $query);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}
?>