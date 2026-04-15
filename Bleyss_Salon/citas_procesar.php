<?php
include("conexion.php");

$id = $_GET['id'];
$accion = $_GET['accion'];

if ($accion == 'confirmar') {
    $sql = "UPDATE Citas SET Estado = 2 WHERE idCitas = $id";
} 
elseif ($accion == 'cancelar') {
    // Aplicamos tu regla: Estado 0 es borrado lógico
    $sql = "UPDATE Citas SET Estado = 0 WHERE idCitas = $id";
} 
elseif ($accion == 'reprogramar') {
    $n_fecha = $_POST['nueva_fecha'];
    $n_hora = $_POST['nueva_hora'];
    // Al reprogramar, vuelve a estado 1 (Pendiente) para que la dueña la valide
    $sql = "UPDATE Citas SET Fecha = '$n_fecha', hora_inicio = '$n_hora', Estado = 1 WHERE idCitas = $id";
}

if (mysqli_query($conexion, $sql)) {
    header("Location: citas_forms_lista.php?msg=ok");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>