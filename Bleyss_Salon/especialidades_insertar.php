<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nom_especialidad']);
    $desc   = mysqli_real_escape_string($conexion, $_POST['descrip_especialidad']);
    $estado = 1;

    $sql = "INSERT INTO Especialidades (Nom_especialidad, Descrip_especialidad, Estado) 
            VALUES ('$nombre', '$desc', '$estado')";

    if (mysqli_query($conexion, $sql)) {
        header("Location: especialidades_forms_lista.php");
    } else {
        echo "Error al registrar: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>