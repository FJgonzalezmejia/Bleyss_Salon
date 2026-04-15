<?php
$conexion = mysqli_connect("localhost", "root", "", "salonbleyss");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['idUsuarios'];
    $tipo_accion = $_POST['accion'];

    if ($tipo_accion == "actualizar") {
        $nombre = $_POST['nombre_user'];
        $email  = $_POST['email_user'];
        $rol    = $_POST['rol'];
        $estado = $_POST['estado'];

        $sql = "UPDATE Usuarios 
                SET Nombre_user = '$nombre', 
                    Email_user = '$email', 
                    Rol = '$rol',
                    Estado = '$estado' 
                WHERE idUsuarios = $id";
    } 
    elseif ($tipo_accion == "eliminar") {
        $sql = "UPDATE Usuarios SET Estado = 0 WHERE idUsuarios = $id";
    }

    if (mysqli_query($conexion, $sql)) {
        header("Location: usuarios_forms_lista.php?status=updated");
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>