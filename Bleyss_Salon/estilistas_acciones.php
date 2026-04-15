<?php
$conexion = mysqli_connect("localhost", "root", "", "salonbleyss");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = mysqli_real_escape_string($conexion, $_POST['idEstilista']);
    $accion = $_POST['accion'];
    $sql = ""; 

    if ($accion == "actualizar") {
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $tel    = mysqli_real_escape_string($conexion, $_POST['telefono']);
        $esp    = mysqli_real_escape_string($conexion, $_POST['id_especialidad']);
        $estado = mysqli_real_escape_string($conexion, $_POST['estado']);

        // Actualización incluyendo la llave foránea
        $sql = "UPDATE Estilista SET 
                Nombre_estilista = '$nombre', 
                Telefono_estilista = '$tel', 
                Especialidades_id_especialidades = '$esp', 
                Estado = '$estado' 
                WHERE idEstilista = '$id'"; 

    } elseif ($accion == "eliminar") {
        // Borrado lógico: Desactivar en la aplicación, mantener en la DB
        $sql = "UPDATE Estilista SET Estado = 0 WHERE idEstilista = '$id'"; 
    }

    if (!empty($sql)) {
        if (mysqli_query($conexion, $sql)) {
            header("Location: estilistas_forms_lista.php?status=success");
            exit(); 
        } else {
            echo "Error de SQL: " . mysqli_error($conexion);
        }
    }
}
mysqli_close($conexion);
?>