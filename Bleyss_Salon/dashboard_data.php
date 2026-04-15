<?php
// dashboard_data.php
include("conexion.php");

// 1. Consulta para las últimas 5 citas SOLO PENDIENTES (Estado = 1)
$sql_recientes = "SELECT c.Fecha, c.hora_inicio, cl.Nombre_cliente, cl.Apellido_cliente, s.Nombre_servicio 
                  FROM Citas c
                  JOIN Cliente cl ON c.Cliente_idCliente = cl.idCliente
                  JOIN Servicio s ON c.Servicio_idServicio = s.idServicio
                  WHERE c.Estado = 1 
                  ORDER BY c.Fecha ASC, c.hora_inicio ASC 
                  LIMIT 5";
$res_citas_recientes = mysqli_query($conexion, $sql_recientes);

// 2. Consulta para la gráfica (Solo contar citas pendientes de la semana actual)
$dias_stats = [
    'Lunes' => 0, 'Martes' => 0, 'Miércoles' => 0, 
    'Jueves' => 0, 'Viernes' => 0, 'Sábado' => 0, 'Domingo' => 0
];

$sql_stats = "SELECT DAYNAME(Fecha) as dia, COUNT(*) as total 
              FROM Citas 
              WHERE Estado = 1 
              AND YEARWEEK(Fecha, 1) = YEARWEEK(CURDATE(), 1)
              GROUP BY dia";

$res_stats = mysqli_query($conexion, $sql_stats);

// Traducción de días si tu MySQL está en inglés
$traduccion = [
    'Monday' => 'Lunes', 'Tuesday' => 'Martes', 'Wednesday' => 'Miércoles', 
    'Thursday' => 'Jueves', 'Friday' => 'Viernes', 'Saturday' => 'Sábado', 'Sunday' => 'Domingo'
];

while($row = mysqli_fetch_assoc($res_stats)) {
    $nombre_dia = $traduccion[$row['dia']] ?? $row['dia'];
    if(isset($dias_stats[$nombre_dia])) {
        $dias_stats[$nombre_dia] = $row['total'];
    }
}

// 3. Totales para las tarjetas (Solo activos)
$total_clientes = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) as t FROM Cliente WHERE Estado = 1"))['t'];
$total_servicios = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) as t FROM Servicio WHERE Estado = 1"))['t'];
?>