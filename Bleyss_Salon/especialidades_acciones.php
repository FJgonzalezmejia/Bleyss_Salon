<?php
include("conexion.php");

$id = $_POST['id_especialidad'];
$nombre = $_POST['nom_especialidad'];
$descripcion = $_POST['descrip_especialidad'];

if (empty($id)) {
    // Si no hay ID, es un nuevo registro. Estado por defecto 1 (Activo)
    $query = "INSERT INTO Especialidades (Nom_especialidad, Descrip_especialidad, Estado) 
              VALUES ('$nombre', '$descripcion', 1)";
} else {
    // Si hay ID, actualizamos el existente
    $query = "UPDATE Especialidades SET 
              Nom_especialidad = '$nombre', 
              Descrip_especialidad = '$descripcion' 
              WHERE idEspecialidades = '$id'";
}

if (mysqli_query($conexion, $query)) {
    header("Location: especialidades_forms_lista.php");
} else {
    echo "Error en la operación: " . mysqli_error($conexion);
}
?>