<?php 
include("conexion.php");
// Consulta que trae TODO lo que NO sea estado 1 (Pendiente)
$query = "SELECT c.idCitas, cl.Nombre_cliente, cl.Apellido_cliente, s.Nombre_servicio, e.Nombre_estilista, c.Fecha, c.Estado 
          FROM Citas c
          JOIN Cliente cl ON c.Cliente_idCliente = cl.idCliente
          JOIN Servicio s ON c.Servicio_idServicio = s.idServicio
          JOIN Estilista e ON c.Estilista_idEstilista = e.idEstilista
          WHERE c.Estado != 1 
          ORDER BY c.Fecha DESC";
$reporte = mysqli_query($conexion, $query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Citas - Bleyss</title>
    <style>
        * { box-sizing: border-box; font-family: sans-serif; margin: 0; padding: 0; }
        .main-content { padding: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; text-align: center; padding: 12px; }
        th { background: #eee; }
        .badge { padding: 5px 10px; border-radius: 4px; color: white; font-weight: bold; font-size: 12px; }
        .bg-finalizada { background: #28a745; }
        .bg-cancelada { background: #dc3545; }
        .bg-repro { background: #ffc107; color: black; }
        .btn-volver { display: inline-block; margin-bottom: 20px; text-decoration: none; color: black; border: 1px solid black; padding: 10px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="main-content">
        <a href="citas_forms_lista.php" class="btn-volver">⬅ Volver a Citas Pendientes</a>
        <h1>📋 Historial y Reporte de Citas</h1>
        <table>
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php while($f = mysqli_fetch_assoc($reporte)): ?>
                <tr>
                    <td><?php echo $f['Nombre_cliente']." ".$f['Apellido_cliente']; ?></td>
                    <td><?php echo $f['Nombre_servicio']; ?></td>
                    <td><?php echo $f['Fecha']; ?></td>
                    <td>
                        <?php 
                        if($f['Estado'] == 2) echo '<span class="badge bg-finalizada">FINALIZADA</span>';
                        if($f['Estado'] == 0) echo '<span class="badge bg-cancelada">CANCELADA</span>';
                        if($f['Estado'] == 3) echo '<span class="badge bg-repro">REPROGRAMADA</span>';
                        ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>