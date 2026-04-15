<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibimos los datos del formulario (asegúrate que los names coincidan)
    $fecha = $_POST['fecha'];
    $hora_inicio = $_POST['h_inicio'];
    $hora_fin = $_POST['h_fin'];
    $observacion = $_POST['observacion'];
    $idServicio = $_POST['idServicio'];
    $idEstilista = $_POST['idEstilista'];
    $idCliente = $_POST['idCliente'];

    // Inserción respetando las llaves foráneas de tu diagrama
    $query = "INSERT INTO Citas (Fecha, hora_inicio, Hora_fin, Observacion, Estado, Servicio_idServicio, Estilista_idEstilista, Cliente_idCliente) 
              VALUES ('$fecha', '$hora_inicio', '$hora_fin', '$observacion', 1, '$idServicio', '$idEstilista', '$idCliente')";

    if (mysqli_query($conexion, $query)) {
        header("Location: citas_forms_lista.php?status=success");
    } else {
        echo "Error al registrar la cita: " . mysqli_error($conexion);
    }
}
?>