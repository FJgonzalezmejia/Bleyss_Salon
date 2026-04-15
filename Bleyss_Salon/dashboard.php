<?php include("dashboard_data.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Bleyss Salón</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; }
        .dashboard-container { display: grid; grid-template-columns: 250px 1fr; grid-template-rows: 100px 1fr; height: 100vh; }
        .logo-area { border: 2px solid black; display: flex; justify-content: center; align-items: center; font-size: 28px; font-weight: bold; margin: 10px; text-transform: uppercase; }
        .sidebar { grid-row: 2; border: 2px solid black; margin: 0 10px 10px 10px; padding: 20px; }
        .btn-menu { display: block; text-decoration: none; color: black; padding: 12px 15px; border: 1px solid #333; margin-bottom: 10px; border-radius: 5px; }
        .btn-menu.active { background-color: #e0e0e0; font-weight: bold; border: 2px solid black; }
        .header-panel { grid-column: 2; border: 2px solid black; margin: 10px 10px 0 0; display: flex; align-items: center; padding-left: 20px; font-size: 24px; font-weight: bold; }
        .main-content { grid-column: 2; padding: 20px; overflow-y: auto; }

        /* Estadísticas y Gráfica */
        .stats-row { display: flex; gap: 20px; margin-bottom: 30px; }
        .chart-box { border: 2px solid black; flex: 2; padding: 20px; }
        .info-cards-container { display: flex; flex-direction: column; gap: 15px; flex: 1; }
        .info-card { border: 2px solid black; padding: 20px; text-align: center; transition: 0.3s; }
        .info-card:hover { background: #f9f9f9; transform: translateY(-3px); }

        /* Estilo de Barras */
        .bar-wrapper { display: flex; flex-direction: column; align-items: center; flex: 1; }
        .bar { 
            width: 35px; 
            background: black; 
            transition: height 0.5s ease, background 0.3s; 
            border-radius: 3px 3px 0 0;
            cursor: pointer;
        }
        .bar:hover { background: #444; }
        .dia-label { margin-top: 10px; font-size: 12px; font-weight: bold; text-transform: uppercase; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 2px solid black; text-align: center; padding: 12px; }
        th { background-color: #f2f2f2; text-transform: uppercase; font-size: 13px; }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="logo-area">Bleyss</div>
    <nav class="sidebar">
        <ul>
            <li><a href="dashboard.php" class="btn-menu">📊 Dashboard</a></li>
            <li><a href="citas_forms_lista.php" class="btn-menu">📅 Citas</a></li>
            <li><a href="clientes_forms_lista.php" class="btn-menu active">👥 Clientes</a></li>
            <li><a href="servicios_forms_lista.php" class="btn-menu">✂️ Servicios</a></li>
            <li><a href="estilistas_forms_lista.php" class="btn-menu">👤 Estilistas</a></li>
            <li><a href="especialidades_forms_lista.php" class="btn-menu">💅 Especialidades</a></li>
            <li><a href="usuarios_forms_lista.php" class="btn-menu">👥 Usuarios</a></li>
        </ul>
    </nav>

    <header class="header-panel">Resumen del Negocio (Solo Activos)</header>

    <main class="main-content">
        <div class="stats-row">
            <section class="chart-box">
                <strong style="display: block; margin-bottom: 15px;">Actividad de Citas esta Semana</strong>
                <div style="display: flex; align-items: flex-end; justify-content: space-around; height: 180px; border-bottom: 3px solid black; border-left: 3px solid black; padding: 0 10px;">
                    
                    <?php 
                    $max_citas = max($dias_stats) > 0 ? max($dias_stats) : 1; 
                    foreach($dias_stats as $dia => $cantidad): 
                        $porcentaje = ($cantidad / $max_citas) * 100;
                        // Acortar nombre del día
                        $nom_dia = substr($dia, 0, 1);
                    ?>
                    <div class="bar-wrapper">
                        <div class="bar" style="height: <?php echo $porcentaje; ?>%;" title="<?php echo $cantidad; ?> citas"></div>
                        <span class="dia-label"><?php echo $nom_dia; ?></span>
                    </div>
                    <?php endforeach; ?>

                </div>
            </section>

            <div class="info-cards-container">
                <div class="info-card">
                    <span style="font-size: 14px; color: #666;">CLIENTES ACTIVOS</span><br>
                    <strong style="font-size: 32px;"><?php echo $total_clientes; ?></strong>
                </div>
                <div class="info-card">
                    <span style="font-size: 14px; color: #666;">SERVICIOS DISPONIBLES</span><br>
                    <strong style="font-size: 32px;"><?php echo $total_servicios; ?></strong>
                </div>
            </div>
        </div>

        <h3>Próximas Citas (Últimas 5)</h3>
        <table>
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Fecha / Hora</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($res_citas_recientes) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($res_citas_recientes)): ?>
                    <tr>
                        <td><?php echo $row['Nombre_cliente'] . " " . $row['Apellido_cliente']; ?></td>
                        <td><?php echo $row['Nombre_servicio']; ?></td>
                        <td>
                            <span style="background: #fff9c4; padding: 2px 5px; border-radius: 3px; font-size: 11px; border: 1px solid #fbc02d;">PENDIENTE</span>
                            <strong><?php echo date("d/m", strtotime($row['Fecha'])); ?></strong> a las <?php echo $row['hora_inicio']; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3">No hay citas activas agendadas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>

</body>
</html>