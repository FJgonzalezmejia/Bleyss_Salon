<?php include("clientes_tabla.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes - Bleyss Salón</title>
    <style>
        * { box-sizing: border-box; font-family: sans-serif; margin: 0; padding: 0; }
        
        /* Layout con bordes delgados (1px) */
        .dashboard-container { display: grid; grid-template-columns: 250px 1fr; grid-template-rows: 100px 1fr; height: 100vh; }
        .logo-area { border: 1px solid black; display: flex; justify-content: center; align-items: center; font-size: 28px; font-weight: bold; margin: 10px; text-transform: uppercase; }
        .sidebar { grid-row: 2; border: 1px solid black; margin: 0 10px 10px 10px; padding: 20px; }
        
        .btn-menu { display: block; text-decoration: none; color: black; padding: 12px 15px; border: 1px solid #333; margin-bottom: 10px; border-radius: 5px; }
        .btn-menu:hover { background: black; color: white; }
        .btn-menu.active { background: #e0e0e0; font-weight: bold; }
        
        .header-panel { grid-column: 2; border: 1px solid black; margin: 10px 10px 0 0; display: flex; align-items: center; padding-left: 20px; font-size: 24px; font-weight: bold; }
        .main-content { grid-column: 2; padding: 20px; overflow-y: auto; }
        
        /* TABLA NORMALIZADA */
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid black; text-align: center; padding: 12px; }
        th { background: #f2f2f2; }
        
        /* Botones de acción con margen simple */
        .btn-edit { border: none; padding: 6px 12px; border-radius: 3px; cursor: pointer; background: #333; color: white; font-weight: bold; font-size: 13px; margin-right: 5px; }
        .btn-status { text-decoration: none; padding: 6px 12px; border-radius: 3px; color: white; font-size: 13px; font-weight: bold; display: inline-block; }

        /* Quitar Flex de las celdas para evitar el margen doble */
        .acciones-cell {
            display: table-cell; /* Volver al comportamiento estándar de tabla */
            vertical-align: middle;
        }

        .modal { display: none; position: fixed; z-index: 10; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 5% auto; padding: 20px; border: 1px solid black; width: 400px; border-radius: 8px; }
        
        form input, form select { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid black; }
        .btn-nuevo { background: #000; color: white; padding: 10px 20px; cursor: pointer; border: none; margin-bottom: 20px; border-radius: 4px; }
        
        .status-active { color: green; font-weight: bold; }
        .status-inactive { color: red; font-weight: bold; }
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

    <header class="header-panel">Gestión de Clientes</header>

    <main class="main-content">
        <button class="btn-nuevo" onclick="document.getElementById('modalCliente').style.display='block'">+ Registrar Nuevo Cliente</button>

        <div style="margin-bottom: 15px; display: flex; gap: 10px;">
            <input type="text" id="inputBusqueda" onkeyup="filtrarClientes()" placeholder="🔍 Buscar por nombre o apellido..." 
                style="flex: 3; padding: 12px; border: 1px solid black; border-radius: 4px;">

            <select id="filtroEstado" onchange="filtrarClientes()" 
                    style="flex: 1; padding: 12px; border: 1px solid black; border-radius: 4px; cursor: pointer;">
                <option value="TODOS">🌐 Todos</option>
                <option value="ACTIVO">✅ Activos</option>
                <option value="INACTIVO">❌ Inactivos</option>
            </select>
        </div>

        <table id="tablaClientes">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($fila = mysqli_fetch_assoc($resultado)) { ?>
                    <tr>
                        <td><?php echo $fila['Nombre_cliente']; ?></td>
                        <td><?php echo $fila['Apellido_cliente']; ?></td>
                        <td><?php echo $fila['Telefono_cliente']; ?></td>
                        
                        <td class="<?php echo ($fila['Estado'] == 1) ? 'status-active' : 'status-inactive'; ?>">
                            <?php echo ($fila['Estado'] == 1) ? "ACTIVO" : "INACTIVO"; ?>
                        </td>

                        <td class="acciones-cell">
                            <button class="btn-edit" 
                                onclick="abrirModalEditar('<?php echo $fila['idCliente']; ?>', '<?php echo $fila['Nombre_cliente']; ?>', '<?php echo $fila['Apellido_cliente']; ?>', '<?php echo $fila['Telefono_cliente']; ?>', '<?php echo $fila['Estado']; ?>')">
                                Editar
                            </button>
                            
                            <a href="clientes_estado.php?id=<?php echo $fila['idCliente']; ?>&estado=<?php echo $fila['Estado']; ?>" 
                               class="btn-status"
                               style="background: <?php echo ($fila['Estado'] == 1) ? '#ff4d4d' : '#28a745'; ?>;">
                               <?php echo ($fila['Estado'] == 1) ? "Desactivar" : "Activar"; ?>
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>
</div>

<div id="modalCliente" class="modal">
    <div class="modal-content">
        <span style="float:right; cursor:pointer;" onclick="document.getElementById('modalCliente').style.display='none'">&times;</span>
        <h3>Nuevo Cliente</h3><hr><br>
        <form action="clientes_insertar.php" method="POST">
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="apellido" placeholder="Apellido" required>
            <input type="text" name="telefono" placeholder="Teléfono" required>
            <button type="submit" class="btn-nuevo" style="width:100%">Guardar</button>
        </form>
    </div>
</div>

<div id="modalEditar" class="modal">
    <div class="modal-content">
        <span style="float:right; cursor:pointer;" onclick="document.getElementById('modalEditar').style.display='none'">&times;</span>
        <h3>Editar Cliente</h3><hr><br>
        <form action="clientes_acciones.php" method="POST">
            <input type="hidden" name="idCliente" id="edit_id">
            <input type="text" name="nombre" id="edit_nombre" required>
            <input type="text" name="apellido" id="edit_apellido" required>
            <input type="text" name="telefono" id="edit_telefono" required>
            <select name="estado" id="edit_estado">
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
            </select>
            <button type="submit" name="accion" value="actualizar" class="btn-nuevo" style="width:100%; background: #28a745;">Actualizar</button>
        </form>
    </div>
</div>

<script>
    function filtrarClientes() {
        let input = document.getElementById("inputBusqueda").value.toUpperCase();
        let filtroEstado = document.getElementById("filtroEstado").value.toUpperCase();
        let tabla = document.getElementById("tablaClientes");
        let tr = tabla.getElementsByTagName("tr");

        for (let i = 1; i < tr.length; i++) {
            let tdNombre = tr[i].getElementsByTagName("td")[0];
            let tdApellido = tr[i].getElementsByTagName("td")[1];
            let tdEstado = tr[i].getElementsByTagName("td")[3];

            if (tdNombre && tdApellido && tdEstado) {
                let textoNombre = tdNombre.textContent || tdNombre.innerText;
                let textoApellido = tdApellido.textContent || tdApellido.innerText;
                let textoEstado = tdEstado.textContent || tdEstado.innerText;

                let coincideTexto = (textoNombre.toUpperCase().indexOf(input) > -1 || 
                                     textoApellido.toUpperCase().indexOf(input) > -1);
                
                let coincideEstado = (filtroEstado === "TODOS" || textoEstado.trim() === filtroEstado);

                tr[i].style.display = (coincideTexto && coincideEstado) ? "" : "none";
            }
        }
    }

    function abrirModalEditar(id, nom, ape, tel, est) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nombre').value = nom;
        document.getElementById('edit_apellido').value = ape;
        document.getElementById('edit_telefono').value = tel;
        document.getElementById('edit_estado').value = est;
        document.getElementById('modalEditar').style.display = 'block';
    }

    window.onclick = function(event) {
        if (event.target.className === 'modal') {
            event.target.style.display = "none";
        }
    }
</script>
</body>
</html>