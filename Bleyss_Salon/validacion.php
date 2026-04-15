<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conexion, $_POST['email_user']);
    $password = $_POST['password'];

    // Consulta para obtener al usuario
    $query = "SELECT idUsuarios, Nombre_user, Email_user, Password, Rol, Estado FROM usuarios WHERE Email_user = '$email'";
    $resultado = mysqli_query($conexion, $query);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);

        // Verificamos el borrado lógico (Estado)
        if ($usuario['Estado'] == 0) {
            header("Location: login.php?error=cuenta_desactivada");
        } else {
            // Validación de contraseña
            if ($password === $usuario['Password']) {
                $_SESSION['id'] = $usuario['idUsuarios'];
                $_SESSION['nombre'] = $usuario['Nombre_user'];
                $_SESSION['rol'] = $usuario['Rol'];

                header("Location: dashboard.php");
            } else {
                header("Location: login.php?error=password_incorrecto");
            }
        }
    } else {
    }
} else {
    header("Location: login.php");
}
exit();
?>