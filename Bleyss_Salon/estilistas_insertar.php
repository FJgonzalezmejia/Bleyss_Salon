<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $tel = mysqli_real_escape_string($conexion, $_POST['telefono']);
    $id_esp = $_POST['id_especialidad'];
    $estado = 1;

    $sql = "INSERT INTO Estilista (Nombre_estilista, Telefono_estilista, Estado, Especialidades_idEspecialidades) 
            VALUES ('$nombre', '$tel', '$estado', '$id_esp')";

    if (mysqli_query($conexion, $sql)) {
        header("Location: estilistas_forms_lista.php");
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>