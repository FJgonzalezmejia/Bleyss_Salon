<?php
include("conexion.php");

// Verificamos que lleguen los parámetros necesarios por la URL
if (isset($_GET['id']) && isset($_GET['estado'])) {
    $id = $_GET['id'];
    $estadoActual = $_GET['estado'];
    
    // Si el estado es 1 (Activo), lo cambiamos a 0 (Inactivo) y viceversa
    $nuevoEstado = ($estadoActual == 1) ? 0 : 1;
    
    // Consulta para actualizar el estado en la tabla Cliente
    $query = "UPDATE Cliente SET Estado = '$nuevoEstado' WHERE idCliente = '$id'";
    
    if (mysqli_query($conexion, $query)) {
        // Si tiene éxito, regresamos a la lista de clientes
        header("Location: clientes_forms_lista.php");
        exit(); // Es buena práctica usar exit() tras un header
    } else {
        // En caso de error, mostramos el mensaje técnico
        echo "Error al actualizar el estado del cliente: " . mysqli_error($conexion);
    }
} else {
    // Si alguien intenta entrar a este archivo sin parámetros, lo redirigimos
    header("Location: clientes_forms_lista.php");
}
?>