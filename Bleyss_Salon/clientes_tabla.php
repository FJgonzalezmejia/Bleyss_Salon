<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("conexion.php");

$query = "SELECT idCliente, Nombre_cliente, Apellido_cliente, Telefono_cliente, Estado FROM Cliente";

$resultado = mysqli_query($conexion, $query);

if (!$resultado) {
    die("Error en la consulta de clientes: " . mysqli_error($conexion));
}

?>