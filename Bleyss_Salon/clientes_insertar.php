<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre   = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($conexion, $_POST['apellido']);
    $telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);
    $estado   = 1;

    $sql = "INSERT INTO Cliente (Nombre_cliente, Apellido_cliente, Telefono_cliente, Estado) 
            VALUES ('$nombre', '$apellido', '$telefono', '$estado')";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('Cliente guardado'); window.location.href='clientes_forms_lista.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>