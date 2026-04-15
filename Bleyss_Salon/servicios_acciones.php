<?php
$conexion = mysqli_connect("localhost", "root", "", "salonbleyss");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id      = mysqli_real_escape_string($conexion, $_POST['idServicio']);
    $accion  = $_POST['accion'];
    $sql     = ""; 

    if ($accion == "actualizar") {
        $nombre   = mysqli_real_escape_string($conexion, $_POST['nombre_servicio']);
        $desc     = mysqli_real_escape_string($conexion, $_POST['descrip_servicio']);
        $duracion = mysqli_real_escape_string($conexion, $_POST['duracion_min']);
        $precio   = mysqli_real_escape_string($conexion, $_POST['precio_aprox']);
        $estado   = mysqli_real_escape_string($conexion, $_POST['estado']);

        // idServicio, Nombre_servicio, Descrip_servicio, Duracion_min, Precio_aprox, Estado
        $sql = "UPDATE servicio SET 
                Nombre_servicio = '$nombre', 
                Descrip_servicio = '$desc', 
                Duracion_min = '$duracion', 
                Precio_aprox = '$precio', 
                Estado = '$estado' 
                WHERE idServicio = '$id'"; 

        } elseif ($accion == "eliminar") {
            $sql = "UPDATE servicio SET Estado = 0 WHERE idServicio = '$id'"; 
        }

    if (!empty($sql)) {
        if (mysqli_query($conexion, $sql)) {
            header("Location: servicios_forms_lista.php?status=success");
            exit(); 
        } else {
            echo "Error de SQL: " . mysqli_error($conexion);
        }
    }
}
mysqli_close($conexion);
?>