<?php 
// IMPORTANTE: Este archivo debe realizar la consulta: SELECT * FROM Servicio
include("servicios_tabla.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - Bleyss Salón</title>
    <style>
        * { box-sizing: border-box; font-family: sans-serif; margin: 0; padding: 0; }
        .dashboard-container { display: grid; grid-template-columns: 250px 1fr; grid-template-rows: 100px 1fr; height: 100vh; }
        .logo-area { border: 2px solid black; display: flex; justify-content: center; align-items: center; font-size: 28px; font-weight: bold; margin: 10px; text-transform: uppercase; }
        .sidebar { grid-row: 2; border: 2px solid black; margin: 0 10px 10px 10px; padding: 20px; display: flex; flex-direction: column; }
        .btn-menu { display: block; text-decoration: none; color: black; padding: 12px 15px; border: 1px solid #333; margin-bottom: 10px; border-radius: 5px; transition: 0.3s; }
        .btn-menu:hover { background: black; color: white; }
        .btn-menu.active { background: #e0e0e0; font-weight: bold; }
        .header-panel { grid-column: 2; border: 2px solid black; margin: 10px 10px 0 0; display: flex; align-items: center; padding-left: 20px; font-size: 24px; font-weight: bold; }
        .main-content { grid-column: 2; padding: 20px; overflow-y: auto; }
        .btn-nuevo { background: #000; color: white; padding: 10px 20px; cursor: pointer; border: none; margin-bottom: 20px; border-radius: 4px; }
        .modal { display: none; position: fixed; z-index: 10; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 5% auto; padding: 20px; border: 2px solid black; width: 450px; border-radius: 8px; }
        form input, form select, form textarea { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid black; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 2px solid black; text-align: center; padding: 12px; }
        th { background: #f2f2f2; }
        .status-active { color: green; font-weight: bold; }
        .status-inactive { color: red; font-weight: bold; }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="logo-area">Bleyss</div>

    <nav class="sidebar">
        <a href="dashboard.php" class="btn-menu">📊 Dashboard</a>
        <a href="citas_forms_lista.php" class="btn-menu">📅 Citas</a>
        <a href="clientes_forms_lista.php" class="btn-menu">👥 Clientes</a>
        <a href="servicios_forms_lista.php" class="btn-menu active">✂️ Servicios</a>
        <a href="estilistas_forms_lista.php" class="btn-menu">👤 Estilistas</a>
        <a href="especialidades_forms_lista.php" class="btn-menu">💅 Especialidades</a>
        <a href="usuarios_forms_lista.php" class="btn-menu">👥 Usuarios</a>
    </nav>

    <header class="header-panel">Gestión de Servicios</header>

    <main class="main-content">
        <button class="btn-nuevo" onclick="document.getElementById('modalServicio').style.display='block'">
            + Registrar Nuevo Servicio
        </button>
        
        <div style="margin-bottom: 15px; display: flex; gap: 10px;">
            <input type="text" id="inputBusqueda" onkeyup="buscarServicio()" placeholder="🔍 Buscar servicio..." style="flex: 3; padding: 12px; border: 2px solid black;">
            <select id="filtroEstado" onchange="buscarServicio()" style="flex: 1; border: 2px solid black;">
                <option value="TODOS">🌐 Todos</option>
                <option value="ACTIVO">✅ Activos</option>
                <option value="INACTIVO">❌ Inactivos</option>
            </select>
        </div>

        <table id="tablaServicios">
            <thead>
                <tr>
                    <th>Servicio</th>
                    <th>Descripción</th>
                    <th>Duración</th>
                    <th>Precio Aprox.</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
                    <?php while($fila = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td><?php echo $fila['Nombre_servicio']; ?></td>
                        <td><?php echo $fila['Descrip_servicio']; ?></td>
                        <td><?php echo $fila['Duracion_min']; ?> min</td>
                        <td>Q <?php echo number_format($fila['Precio_aprox'] ?? 0, 2); ?></td>
                        <td class="<?php echo ($fila['Estado'] == 1) ? 'status-active' : 'status-inactive'; ?>">
                            <?php echo ($fila['Estado'] == 1) ? "Activo" : "Inactivo"; ?>
                        </td>
                        <td>
                            <button class="btn-nuevo" style="padding: 5px 10px;" 
                                onclick="abrirModalModificar('<?php echo $fila['idServicio']; ?>', '<?php echo $fila['Nombre_servicio']; ?>', '<?php echo $fila['Descrip_servicio']; ?>', '<?php echo $fila['Duracion_min']; ?>', '<?php echo $fila['Precio_aprox']; ?>', '<?php echo $fila['Estado']; ?>')">
                                Modificar
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>

<div id="modalServicio" class="modal">
    <div class="modal-content">
        <span style="float:right; cursor:pointer;" onclick="document.getElementById('modalServicio').style.display='none'">&times;</span>
        <h3>Registrar Servicio</h3><hr><br>
        <form action="servicios_insertar.php" method="POST">
            <input type="text" name="nombre_servicio" placeholder="Nombre" required>
            <textarea name="descrip_servicio" placeholder="Descripción" required></textarea>
            <label>Duración (Minutos):</label>
            <input type="number" name="duracion_min" placeholder="Ej: 45" required>
            <input type="number" step="0.01" name="precio_aprox" placeholder="Precio" required>
            <button type="submit" class="btn-nuevo" style="width:100%">Guardar</button>
        </form>
    </div>
</div>

<div id="modalModificar" class="modal">
    <div class="modal-content">
        <span style="float:right; cursor:pointer;" onclick="cerrarModificar()">&times;</span>
        <h3>Modificar Servicio</h3><hr><br>
        <form action="servicios_acciones.php" method="POST">
            <input type="hidden" name="idServicio" id="mod_id">
            <input type="text" name="nombre_servicio" id="mod_nombre" required>
            <textarea name="descrip_servicio" id="mod_desc" required></textarea>
            <label>Duración (Minutos):</label>
            <input type="number" name="duracion_min" id="mod_duracion" required>
            <input type="number" step="0.01" name="precio_aprox" id="mod_precio" required>
            <select name="estado" id="mod_estado">
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
            </select>
            <button type="submit" name="accion" value="actualizar" class="btn-nuevo" style="background: #28a745; width:100%;">Actualizar</button>
        </form>
    </div>
</div>

<script>
    function abrirModalModificar(id, nombre, desc, duracion, precio, estado) {
        document.getElementById('mod_id').value = id;
        document.getElementById('mod_nombre').value = nombre;
        document.getElementById('mod_desc').value = desc;
        document.getElementById('mod_duracion').value = duracion;
        document.getElementById('mod_precio').value = precio;
        document.getElementById('mod_estado').value = estado;
        document.getElementById('modalModificar').style.display = 'block';
    }
    function cerrarModificar() { document.getElementById('modalModificar').style.display = 'none'; }
    
    function buscarServicio() {
        var input = document.getElementById("inputBusqueda").value.toUpperCase();
        var status = document.getElementById("filtroEstado").value.toUpperCase();
        var tr = document.getElementById("tablaServicios").getElementsByTagName("tr");

        for (var i = 1; i < tr.length; i++) {
            var tdText = tr[i].cells[0].textContent.toUpperCase() + tr[i].cells[1].textContent.toUpperCase();
            var tdStatus = tr[i].cells[4].textContent.toUpperCase().trim();
            var matchText = tdText.indexOf(input) > -1;
            var matchStatus = (status === "TODOS" || tdStatus === status);
            tr[i].style.display = (matchText && matchStatus) ? "" : "none";
        }
    }
</script>
</body>
</html>