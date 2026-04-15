<?php 
include("conexion.php");
include("citas_tablas.php"); 

// Consultas para los selects de los modales (registros activos)
$res_clientes  = mysqli_query($conexion, "SELECT idCliente, Nombre_cliente, Apellido_cliente FROM Cliente WHERE Estado != 0 ORDER BY Nombre_cliente ASC");
$res_servicios = mysqli_query($conexion, "SELECT idServicio, Nombre_servicio FROM Servicio WHERE Estado != 0 ORDER BY Nombre_servicio ASC");
$res_estilistas = mysqli_query($conexion, "SELECT idEstilista, Nombre_estilista FROM Estilista WHERE Estado != 0 ORDER BY Nombre_estilista ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citas - Bleyss Salón</title>
    <style>
        :root { --border-color: #000; --hover-bg: #f0f0f0; --active-bg: #e0e0e0; }
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; }
        
        /* Layout Principal */
        .dashboard-container { display: grid; grid-template-columns: 250px 1fr; grid-template-rows: 80px 1fr; height: 100vh; }
        
        /* Sidebar y Logo */
        .logo-area { border: 1px solid var(--border-color); display: flex; justify-content: center; align-items: center; font-size: 28px; font-weight: bold; margin: 10px; text-transform: uppercase; }
        .sidebar { grid-row: 2; border: 1px solid var(--border-color); margin: 0 10px 10px 10px; padding: 20px; background: #fff; }
        .btn-menu { display: block; text-decoration: none; color: black; padding: 12px 15px; border: 1px solid #333; margin-bottom: 10px; border-radius: 5px; transition: 0.3s; }
        .btn-menu:hover { background: var(--hover-bg); }
        .btn-menu.active { background: var(--active-bg); font-weight: bold; }

        /* Header y Contenido */
        .header-panel { grid-column: 2; border: 1px solid var(--border-color); margin: 10px 10px 0 0; display: flex; align-items: center; padding-left: 20px; font-size: 24px; font-weight: bold; }
        .main-content { grid-column: 2; padding: 20px; overflow-y: auto; }
        
        /* Botones y Acciones */
        .btn-nuevo { background: #000; color: white; padding: 10px 20px; cursor: pointer; border: none; border-radius: 4px; transition: 0.3s; text-decoration: none; font-size: 14px; }
        .btn-nuevo:hover { opacity: 0.8; }
        .btn-accion { display: inline-flex; align-items: center; justify-content: center; width: 35px; height: 35px; text-decoration: none; color: black; border: 1px solid black; border-radius: 4px; font-size: 16px; cursor: pointer; background: white; transition: 0.2s; }
        .btn-accion:hover { background: var(--hover-bg); }

        /* Tabla */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid var(--border-color); text-align: center; padding: 12px; }
        th { background: #f2f2f2; font-weight: bold; }
        .col-obs { max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        /* Modales */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); }
        .modal-content { background: white; margin: 5% auto; padding: 25px; border: 1px solid #000; width: 500px; border-radius: 8px; position: relative; }
        .close { position: absolute; right: 15px; top: 10px; font-size: 24px; cursor: pointer; }
        
        form label { display: block; margin-top: 12px; font-weight: bold; }
        form input, form select, form textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #000; border-radius: 4px; }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="logo-area">Bleyss</div>
    
    <nav class="sidebar">
        <a href="dashboard.php" class="btn-menu">📊 Dashboard</a>
        <a href="citas_forms_lista.php" class="btn-menu active">📅 Citas</a>
        <a href="clientes_forms_lista.php" class="btn-menu">👥 Clientes</a>
        <a href="servicios_forms_lista.php" class="btn-menu">✂️ Servicios</a>
        <a href="estilistas_forms_lista.php" class="btn-menu">👤 Estilistas</a>
        <a href="especialidades_forms_lista.php" class="btn-menu">💅 Especialidades</a>
        <a href="usuarios_forms_lista.php" class="btn-menu">👥 Usuarios</a>
    </nav>

    <header class="header-panel">Gestión de Citas Agendadas</header>

    <main class="main-content">
        <div style="display: flex; gap: 10px;">
            <button class="btn-nuevo" onclick="mostrarModal('modalCita')">+ Agendar Nueva Cita</button>
            <a href="citas_reporte.php" class="btn-nuevo" style="background: #444;">📋 Ver Historial Completo</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Estilista</th>
                    <th>Observación</th>
                    <th>Fecha | Hora</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($resultado)): ?>
                <tr>
                    <td><?php echo $row['Nombre_cliente'] . " " . $row['Apellido_cliente']; ?></td>
                    <td><?php echo $row['Nombre_servicio']; ?></td>
                    <td><?php echo $row['Nombre_estilista']; ?></td>
                    <td class="col-obs">
                        <?php echo !empty($row['Observacion']) ? htmlspecialchars($row['Observacion']) : "<em>Sin obs.</em>"; ?>
                    </td>
                    <td><?php echo $row['Fecha'] . " | " . $row['hora_inicio']; ?></td>
                    <td>
                        <?php 
                            $obs_js = addslashes($row['Observacion'] ?? '');
                            $id = $row['idCitas']; 
                        ?>
                        <button class="btn-accion" title="Reprogramar" onclick="abrirReprogramar('<?php echo $id; ?>', '<?php echo $row['Fecha']; ?>', '<?php echo $row['hora_inicio']; ?>')">📅</button>
                        <a href="citas_acciones.php?accion=finalizar&id=<?php echo $id; ?>" class="btn-accion" style="color: green;" title="Completar">✔️</a>
                        <a href="citas_acciones.php?accion=cancelar&id=<?php echo $id; ?>" class="btn-accion" style="color: red;" title="Cancelar" onclick="return confirm('¿Desea cancelar esta cita?')">✖️</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</div>

<div id="modalCita" class="modal">
    <div class="modal-content">
        <span class="close" onclick="cerrarModal('modalCita')">&times;</span>
        <h3>Agendar Nueva Cita</h3><hr>
        <form action="citas_insertar.php" method="POST">
            <label>Cliente:</label>
            <select name="idCliente" required>
                <?php mysqli_data_seek($res_clientes, 0); while($c = mysqli_fetch_assoc($res_clientes)): ?>
                    <option value="<?php echo $c['idCliente']; ?>"><?php echo $c['Nombre_cliente']." ".$c['Apellido_cliente']; ?></option>
                <?php endwhile; ?>
            </select>

            <label>Servicio:</label>
            <select name="idServicio" required>
                <?php mysqli_data_seek($res_servicios, 0); while($s = mysqli_fetch_assoc($res_servicios)): ?>
                    <option value="<?php echo $s['idServicio']; ?>"><?php echo $s['Nombre_servicio']; ?></option>
                <?php endwhile; ?>
            </select>

            <label>Estilista:</label>
            <select name="idEstilista" required>
                <?php mysqli_data_seek($res_estilistas, 0); while($e = mysqli_fetch_assoc($res_estilistas)): ?>
                    <option value="<?php echo $e['idEstilista']; ?>"><?php echo $e['Nombre_estilista']; ?></option>
                <?php endwhile; ?>
            </select>

            <label>Fecha:</label>
            <input type="date" name="fecha" required>

            <div style="display:flex; gap:10px;">
                <div style="flex:1;"><label>Inicio:</label><input type="time" name="h_inicio" required></div>
                <div style="flex:1;"><label>Fin:</label><input type="time" name="h_fin" required></div>
            </div>

            <label>Observación:</label>
            <textarea name="observacion" rows="2"></textarea>

            <button type="submit" class="btn-nuevo" style="width:100%; margin-top:15px;">Confirmar Registro</button>
        </form>
    </div>
</div>

<div id="modalRepro" class="modal">
    <div class="modal-content">
        <span class="close" onclick="cerrarModal('modalRepro')">&times;</span>
        <h3>Reprogramar Cita</h3><hr>
        <form action="citas_acciones.php" method="POST">
            <input type="hidden" name="idCita" id="repro_id">
            <input type="hidden" name="accion" value="reprogramar">
            <label>Nueva Fecha:</label>
            <input type="date" name="fecha" id="repro_fecha" required>
            <label>Nueva Hora Inicio:</label>
            <input type="time" name="h_inicio" id="repro_hora" required>
            <label>Nueva Hora Fin:</label>
            <input type="time" name="h_fin" required>
            <button type="submit" class="btn-nuevo" style="width:100%; margin-top:20px;">Actualizar Fecha/Hora</button>
        </form>
    </div>
</div>

<div id="modalDetalles" class="modal">
    <div class="modal-content">
        <span class="close" onclick="cerrarModal('modalDetalles')">&times;</span>
        <h3>Observaciones de la Cita</h3><hr><br>
        <p id="detalles_texto" style="line-height: 1.6; color: #333; min-height: 50px;"></p>
        <br>
        <button class="btn-nuevo" style="width:100%" onclick="cerrarModal('modalDetalles')">Cerrar</button>
    </div>
</div>

<script>
    function mostrarModal(id) { document.getElementById(id).style.display = 'block'; }
    function cerrarModal(id) { document.getElementById(id).style.display = 'none'; }

    function abrirReprogramar(id, fecha, hora) {
        document.getElementById('repro_id').value = id;
        document.getElementById('repro_fecha').value = fecha;
        document.getElementById('repro_hora').value = hora;
        mostrarModal('modalRepro');
    }

    function abrirDetalles(obs) {
        document.getElementById('detalles_texto').innerText = obs ? obs : "Sin observaciones registradas.";
        mostrarModal('modalDetalles');
    }

    window.onclick = function(event) { 
        if (event.target.className === 'modal') { event.target.style.display = "none"; }
    }
</script>
</body>
</html>