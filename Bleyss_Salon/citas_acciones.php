<?php
include("conexion.php");

if (isset($_GET['accion']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $accion = $_GET['accion'];

    if ($accion == 'finalizar') {
        // Estado 2 = Finalizada (Ya no aparecerá en la tabla principal)
        $query = "UPDATE Citas SET Estado = 2 WHERE idCitas = '$id'";
    } 
    elseif ($accion == 'cancelar') {
        // Estado 0 = Cancelada (Ya no aparecerá en la tabla principal)
        $query = "UPDATE Citas SET Estado = 0 WHERE idCitas = '$id'";
    }

    if (isset($query) && mysqli_query($conexion, $query)) {
        // Al recargar, como el estado ya no es 1, la cita "desaparece"
        header("Location: citas_forms_lista.php");
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>