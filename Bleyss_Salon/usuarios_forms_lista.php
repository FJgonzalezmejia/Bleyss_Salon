<?php 
include("usuarios_tabla.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios - Bleyss Salón</title>
    <style>
        * { box-sizing: border-box; font-family: sans-serif; margin: 0; padding: 0; }
        
        /* Contenedor Principal con Grid igual al Dashboard */
        .dashboard-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            grid-template-rows: 100px 1fr;
            height: 100vh;
        }

        /* Logo */
        .logo-area {
            border: 2px solid black;
            display: flex; justify-content: center; align-items: center;
            font-size: 28px; font-weight: bold; margin: 10px; text-transform: uppercase;
        }

        /* Sidebar (Copiado exactamente) */
        .sidebar {
            grid-row: 2;
            border: 2px solid black;
            margin: 0 10px 10px 10px;
            padding: 20px;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .btn-menu {
            display: block; text-decoration: none; color: black; padding: 12px 15px;
            border: 1px solid #333; margin-bottom: 10px; border-radius: 5px; transition: 0.3s;
        }
        .btn-menu:hover { background: black; color: white; }
        .btn-menu.active { background: #e0e0e0; font-weight: bold; }
        .panel-control-text { text-align: center; font-weight: bold; padding-bottom: 10px; }

        /* Cabecera Derecha */
        .header-panel {
            grid-column: 2; border: 2px solid black; margin: 10px 10px 0 0;
            display: flex; align-items: center; padding-left: 20px; font-size: 24px; font-weight: bold;
        }

        /* Contenido Principal */
        .main-content { grid-column: 2; padding: 20px; overflow-y: auto; }

        /* Estilos específicos de Usuarios */
        .btn-nuevo { background: #000; color: white; padding: 10px 20px; cursor: pointer; border: none; margin-bottom: 20px; }
        
        /* Modal */
        .modal { display: none; position: fixed; z-index: 10; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 10% auto; padding: 20px; border: 2px solid black; width: 400px; }
        
        /* Formulario y Tabla */
        form input, form select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid black; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 2px solid black; text-align: center; padding: 12px; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

<div class="dashboard-container">
    
    <div class="logo-area">Logo</div>

    <nav class="sidebar">
        <ul>
            <li><a href="dashboard.php" class="btn-menu active">📊 Dashboard</a></li>
            <li><a href="citas_forms_lista.php" class="btn-menu">📅 Citas</a></li>
            <li><a href="clientes_forms_lista.php" class="btn-menu">👥 Clientes</a></li>
            <li><a href="servicios_forms_lista.php" class="btn-menu">✂️ Servicios</a></li>
            <li><a href="estilistas_forms_lista.php" class="btn-menu">👤 Estilistas</a></li>
            <li><a href="especialidades_forms_lista.php" class="btn-menu">💅 Especialidades</a></li>
            <li><a href="usuarios_forms_lista.php" class="btn-menu">👥 Usuarios</a></li>
        </ul>
        <div class="panel-control-text">↑<br>Panel Control</div>
    </nav>

    <header class="header-panel">Gestión de Usuarios</header>

    <main class="main-content">

        <button class="btn-nuevo" onclick="document.getElementById('modalUser').style.display='block'">
            + Agregar Nuevo Usuario
        </button>
        <div style="margin-bottom: 15px; display: flex; gap: 10px;">
            <input type="text" id="inputBusqueda" onkeyup="buscarUsuario()" placeholder="🔍 Buscar por nombre, email o rol..." 
                style="flex: 3; padding: 12px; border: 2px solid black; border-radius: 5px;">

            <select id="filtroEstado" onchange="buscarUsuario()" 
                style="flex: 1; padding: 12px; border: 2px solid black; border-radius: 5px; cursor: pointer;">
                <option value="TODOS">🌐 Mostrar Todos</option>
                <option value="ACTIVO">✅ Solo Activos</option>
                <option value="INACTIVO">❌ Solo Inactivos</option>
            </select>
        </div>
                <table id="tablaUsuarios">
                <thead>
                    <tr>
                        <th>Nombre_user</th>
                        <th>Email_user</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th> </tr>
                </thead>
            <tbody>
                    <?php 
                    if ($resultado && mysqli_num_rows($resultado) > 0) {
                        while($fila = mysqli_fetch_assoc($resultado)) { 
                    ?>
                        <tr>
                            <td><?php echo $fila['Nombre_user']; ?></td>
                            <td><?php echo $fila['Email_user']; ?></td>
                            <td><?php echo $fila['Rol']; ?></td>
                            <td><?php echo ($fila['Estado'] == 1) ? "Activo" : "Inactivo"; ?></td>
                            <td>
                                <button class="btn-nuevo" style="background: #000000; padding: 5px 10px;" 
                                    onclick="abrirModalModificar('<?php echo $fila['idUsuarios']; ?>', '<?php echo $fila['Nombre_user']; ?>', '<?php echo $fila['Email_user']; ?>', '<?php echo $fila['Rol']; ?>', '<?php echo $fila['Estado']; ?>')">
                                    Modificar
                                </button>
                            </td>
                        </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='6'>No hay usuarios registrados actualmente</td></tr>";
                    }
                    ?>
            </tbody>
        </table>
    </main>
</div>

<div id="modalUser" class="modal">
    <div class="modal-content">
        <span style="float:right; cursor:pointer;" onclick="document.getElementById('modalUser').style.display='none'">&times;</span>
        <h3>Registrar Usuario</h3>
        <form action="usuarios_insertar.php" method="POST">
            <input type="text" name="nombre_user" placeholder="Nombre completo (Nombre_user)" required>
            <input type="email" name="email_user" placeholder="Correo electrónico (Email_user)" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <select name="rol">
                <option value="Administrador">Administrador</option>
                <option value="Estilista">Estilista</option>
                <option value="Recepcionista">Recepcionista</option>
            </select>
            <button type="submit" class="btn-nuevo" style="width:100%">Guardar Usuario</button>
        </form>
    </div>
</div>

<div id="modalModificar" class="modal">
    <div class="modal-content" style="width: 450px;">
        <span style="float:right; cursor:pointer;" onclick="cerrarModificar()">&times;</span>
        <h3>Modificar Usuario</h3>
        <hr><br>
        <form action="usuarios_acciones.php" method="POST">
            <input type="hidden" name="idUsuarios" id="mod_id">

            <label>Nombre:</label>
            <input type="text" name="nombre_user" id="mod_nombre" required>

            <label>Email:</label>
            <input type="email" name="email_user" id="mod_email" required>

            <label>Rol:</label>
            <select name="rol" id="mod_rol">
                <option value="Administrador">Administrador</option>
                <option value="Estilista">Estilista</option>
                <option value="Recepcionista">Recepcionista</option>
            </select>

            <label>Estado de la cuenta:</label>
            <select name="estado" id="mod_estado">
                <option value="1">Activo</option>
                <option value="0">Inactivo (Desactivar)</option>
            </select>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" name="accion" value="actualizar" class="btn-nuevo" style="background: #28a745; flex: 1;">Actualizar</button>
                
                <button type="submit" name="accion" value="eliminar" class="btn-nuevo" style="background: #dc3545; flex: 1;" onclick="return confirm('¿Seguro que desea desactivar este usuario?')">Eliminar</button>
                
                <button type="button" class="btn-nuevo" style="background: #6c757d; flex: 1;" onclick="cerrarModificar()">Cancelar</button>
            </div>
        </form>
    </div>
</div>
<script>
    // Cerrar modal al hacer clic fuera
    window.onclick = function(event) {
            if (event.target == document.getElementById('modalUser')) {
                document.getElementById('modalUser').style.display = "none";
            }
    }
    function abrirModalModificar(id, nombre, email, rol, estado) {
        document.getElementById('mod_id').value = id;
        document.getElementById('mod_nombre').value = nombre;
        document.getElementById('mod_email').value = email;
        document.getElementById('mod_rol').value = rol;
        document.getElementById('mod_estado').value = estado; 
        document.getElementById('modalModificar').style.display = 'block';
    }

    function cerrarModificar() {
        document.getElementById('modalModificar').style.display = 'none';
    }

    // Actualizar el window.onclick para cerrar ambos modales
    window.onclick = function(event) {
        let modalNuevo = document.getElementById('modalUser');
        let modalMod = document.getElementById('modalModificar');
        if (event.target == modalNuevo) modalNuevo.style.display = "none";
        if (event.target == modalMod) modalMod.style.display = "none";
    }

    function buscarUsuario() {
    // Declaramos variables
    var input, filter, table, tr, td, i, j, txtValue, found;
    input = document.getElementById("inputBusqueda");
    filter = input.value.toUpperCase();
    table = document.getElementById("tablaUsuarios");
    tr = table.getElementsByTagName("tr");

    // Recorremos todas las filas de la tabla (excepto el encabezado)
    for (i = 1; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td");
        found = false;
        
        // Recorremos las celdas de Nombre(1), Email(2) y Rol(3)
        for (j = 1; j <= 3; j++) {
            if (td[j]) {
                txtValue = td[j].textContent || td[j].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    found = true;
                    break; 
                }
            }
        }
        
        // Si se encuentra la coincidencia se muestra, si no, se oculta
        if (found) {
            tr[i].style.display = "";
        } else {
            tr[i].style.display = "none";
        }
    }
}
function buscarUsuario() {
    var input, filter, select, statusFilter, table, tr, td, i, j, txtValue, foundText, foundStatus;
    
    // Obtener valores de los filtros
    input = document.getElementById("inputBusqueda");
    filter = input.value.toUpperCase();
    
    select = document.getElementById("filtroEstado");
    statusFilter = select.value.toUpperCase();
    
    table = document.getElementById("tablaUsuarios");
    tr = table.getElementsByTagName("tr");

    for (i = 1; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td");
        if (td.length > 0) {
            foundText = false;
            foundStatus = false;

            // 1. Lógica de búsqueda por texto (Nombre, Email, Rol)
            for (j = 1; j <= 3; j++) {
                if (td[j]) {
                    txtValue = td[j].textContent || td[j].innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        foundText = true;
                        break; 
                    }
                }
            }

            // 2. Lógica de filtrado por Estado (Columna 4)
            var cellStatus = td[4].textContent || td[4].innerText;
            cellStatus = cellStatus.toUpperCase().trim();

            if (statusFilter === "TODOS") {
                foundStatus = true;
            } else if (statusFilter === cellStatus) {
                foundStatus = true;
            }

            // 3. Mostrar la fila solo si cumple AMBAS condiciones
            if (foundText && foundStatus) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}
</script>

</body>
</html>