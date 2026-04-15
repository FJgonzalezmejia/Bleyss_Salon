<?php
include("conexion.php");

if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    $idCita = $_GET['id'];

    // CORRECCIÓN: Cambié 'idCita' por 'idCitas' 
    // Si sigue fallando, prueba con 'id_cita'
    $stmt = $conexion->prepare("DELETE FROM Citas WHERE idCitas = ?");
    
    if ($stmt) {
        $stmt->bind_param("i", $idCita);

        if ($stmt->execute()) {
            header("Location: citas_forms_lista.php?msg=eliminado");
            exit(); // Es buena práctica poner exit() después de un header
        } else {
            echo "Error al eliminar la cita: " . $conexion->error;
        }
        $stmt->close();
    } else {
        echo "Error en la preparación de la consulta: " . $conexion->error;
    }
} else {
    header("Location: citas_forms_lista.php");
}

mysqli_close($conexion);
?>