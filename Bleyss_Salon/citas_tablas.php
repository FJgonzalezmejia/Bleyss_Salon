<?php
// citas_tablas.php
include("conexion.php");

// Consulta corregida con los nombres exactos de tu diagrama (idCitas y Observacion)
// Filtramos por Estado = 1 para que solo aparezcan las citas activas
$query = "SELECT 
            c.idCitas, 
            cl.Nombre_cliente, 
            cl.Apellido_cliente, 
            s.Nombre_servicio, 
            e.Nombre_estilista, 
            c.Fecha, 
            c.hora_inicio, 
            c.Observacion 
          FROM Citas c
          INNER JOIN Cliente cl ON c.Cliente_idCliente = cl.idCliente
          INNER JOIN Servicio s ON c.Servicio_idServicio = s.idServicio
          INNER JOIN Estilista e ON c.Estilista_idEstilista = e.idEstilista
          WHERE c.Estado = 1
          ORDER BY c.Fecha ASC, c.hora_inicio ASC";

$resultado = mysqli_query($conexion, $query);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}
?>