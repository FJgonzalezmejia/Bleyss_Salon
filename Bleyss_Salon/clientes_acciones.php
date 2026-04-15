<?php
$conexion = mysqli_connect("localhost", "root", "", "salonbleyss");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id     = mysqli_real_escape_string($conexion, $_POST['idCliente']);
    $accion = $_POST['accion'];
    $sql    = ""; 

    if ($accion == "actualizar") {
        $nombre   = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $apellido = mysqli_real_escape_string($conexion, $_POST['apellido']);
        $telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);
        $estado   = mysqli_real_escape_string($conexion, $_POST['estado']);

        $sql = "UPDATE Cliente SET 
                Nombre_cliente = '$nombre', 
                Apellido_cliente = '$apellido', 
                Telefono_cliente = '$telefono', 
                Estado = '$estado' 
                WHERE idCliente = '$id'"; 

    } elseif ($accion == "eliminar") {
        $sql = "UPDATE Cliente SET Estado = 0 WHERE idCliente = '$id'"; 
    }

    if (!empty($sql)) {
        if (mysqli_query($conexion, $sql)) {
            header("Location: clientes_forms_lista.php?status=success");
            exit(); 
        } else {
            echo "Error de SQL: " . mysqli_error($conexion);
            echo "<br><br><a href='clientes_forms_lista.php'>Volver atrás</a>";
        }
    }
}

mysqli_close($conexion);
?>