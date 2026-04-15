<?php
include("conexion.php");

if (isset($_GET['id']) && isset($_GET['estado'])) {
    $id = $_GET['id'];
    $estadoActual = $_GET['estado'];
    $nuevoEstado = ($estadoActual == 1) ? 0 : 1;
    
    $query = "UPDATE Especialidades SET Estado = '$nuevoEstado' WHERE idEspecialidades = '$id'";
    
    if (mysqli_query($conexion, $query)) {
        header("Location: especialidades_forms_lista.php");
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>