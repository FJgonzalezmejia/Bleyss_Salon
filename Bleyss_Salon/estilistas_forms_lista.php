<?php include("estilistas_tabla.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estilistas - Bleyss Salón</title>
    <style>
        /* Reutilizando tus estilos de servicios/usuarios */
        * { box-sizing: border-box; font-family: sans-serif; margin: 0; padding: 0; }
        .dashboard-container { display: grid; grid-template-columns: 250px 1fr; grid-template-rows: 100px 1fr; height: 100vh; }
        .logo-area { border: 2px solid black; display: flex; justify-content: center; align-items: center; font-size: 28px; font-weight: bold; margin: 10px; text-transform: uppercase; }
        .sidebar { grid-row: 2; border: 2px solid black; margin: 0 10px 10px 10px; padding: 20px; }
        .btn-menu { display: block; text-decoration: none; color: black; padding: 12px 15px; border: 1px solid #333; margin-bottom: 10px; border-radius: 5px; }
        .btn-menu:hover { background: black; color: white; }
        .btn-menu.active { background: #e0e0e0; font-weight: bold; }
        .header-panel { grid-column: 2; border: 2px solid black; margin: 10px 10px 0 0; display: flex; align-items: center; padding-left: 20px; font-size: 24px; font-weight: bold; }
        .main-content { grid-column: 2; padding: 20px; overflow-y: auto; }
        .btn-nuevo { background: #000; color: white; padding: 10px 20px; cursor: pointer; border: none; margin-bottom: 20px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 2px solid black; text-align: center; padding: 12px; }
        th { background: #f2f2f2; }
        .modal { display: none; position: fixed; z-index: 10; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 5% auto; padding: 20px; border: 2px solid black; width: 450px; border-radius: 8px; }
        form input, form select { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid black; }
        .status-active { color: green; font-weight: bold; }
        .status-inactive { color: red; font-weight: bold; }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="logo-area">Bleyss</div>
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
    </nav>

    <header class="header-panel">Gestión de Estilistas</header>

    <main class="main-content">
        <button class="btn-nuevo" onclick="document.getElementById('modalNuevo').style.display='block'">+ Registrar Nuevo Estilista</button>

        <div style="margin-bottom: 15px; display: flex; gap: 10px;">
            <input type="text" id="inputBusqueda" onkeyup="filtrarTabla()" placeholder="🔍 Buscar por nombre o teléfono..." 
                   style="flex: 3; padding: 12px; border: 2px solid black; border-radius: 4px;">

            <select id="filtroEstado" onchange="filtrarTabla()" style="flex: 1; padding: 12px; border: 2px solid black; border-radius: 4px;">
                <option value="TODOS">🌐 Todos</option>
                <option value="ACTIVO">✅ Activos</option>
                <option value="INACTIVO">❌ Inactivos</option>
            </select>
        </div>

        <table id="tablaEstilistas">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Especialidad</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($fila = mysqli_fetch_assoc($resultado)) { ?>
                    <tr>
                        <td><?php echo $fila['Nombre_estilista']; ?></td>
                        <td><?php echo $fila['Telefono_estilista']; ?></td>
                        <td><?php echo $fila['Nom_especialidad']; ?></td>
                        <td class="<?php echo ($fila['Estado'] == 1) ? 'status-active' : 'status-inactive'; ?>">
                            <?php echo ($fila['Estado'] == 1) ? "Activo" : "Inactivo"; ?>
                        </td>
                        <td>
                            <button class="btn-nuevo" style="background: #000000; padding: 5px 10px; margin:0;" 
                                onclick="abrirEditar('<?php echo $fila['idEstilista']; ?>', '<?php echo $fila['Nombre_estilista']; ?>', '<?php echo $fila['Telefono_estilista']; ?>', '<?php echo $fila['Especialidades_idEspecialidades']; ?>', '<?php echo $fila['Estado']; ?>')">
                            Editar
                            </button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>
</div>

<div id="modalNuevo" class="modal">
    <div class="modal-content">
        <span style="float:right; cursor:pointer;" onclick="document.getElementById('modalNuevo').style.display='none'">&times;</span>
        <h3>Nuevo Estilista</h3><hr><br>
        <form action="estilistas_insertar.php" method="POST">
            <input type="text" name="nombre" placeholder="Nombre Estilista" required>
            <input type="text" name="telefono" placeholder="Teléfono" required>
            <label>Especialidad:</label>
            <select name="id_especialidad" required>
                <?php 
                mysqli_data_seek($res_especialidades, 0); // Reiniciar el puntero
                while($e = mysqli_fetch_assoc($res_especialidades)) {
                    echo "<option value='".$e['idEspecialidades']."'>".$e['Nom_especialidad']."</option>";
                } ?>
            </select>
            <button type="submit" class="btn-nuevo" style="width:100%">Guardar Estilista</button>
        </form>
    </div>
</div>

<div id="modalEditar" class="modal">
    <div class="modal-content">
        <span style="float:right; cursor:pointer;" onclick="document.getElementById('modalEditar').style.display='none'">&times;</span>
        <h3>Editar Estilista</h3><hr><br>
        <form action="estilistas_acciones.php" method="POST">
            <input type="hidden" name="idEstilista" id="edit_id">
            <input type="text" name="nombre" id="edit_nombre" required>
            <input type="text" name="telefono" id="edit_telefono" required>
            <label>Especialidad:</label>
            <select name="id_especialidad" id="edit_especialidad">
                <?php 
                mysqli_data_seek($res_especialidades, 0);
                while($e = mysqli_fetch_assoc($res_especialidades)) {
                    echo "<option value='".$e['idEspecialidades']."'>".$e['Nom_especialidad']."</option>";
                } ?>
            </select>
            <select name="estado" id="edit_estado">
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
            </select>
            <button type="submit" name="accion" value="actualizar" class="btn-nuevo" style="width:100%; background: #28a745;">Actualizar</button>
        </form>
    </div>
</div>

<script>
    function abrirEditar(id, nom, tel, esp, est) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nombre').value = nom;
        document.getElementById('edit_telefono').value = tel;
        document.getElementById('edit_especialidad').value = esp;
        document.getElementById('edit_estado').value = est;
        document.getElementById('modalEditar').style.display = 'block';
    }

    function filtrarTabla() {
        var input = document.getElementById("inputBusqueda").value.toUpperCase();
        var statusFilter = document.getElementById("filtroEstado").value.toUpperCase();
        var tr = document.getElementById("tablaEstilistas").getElementsByTagName("tr");

        for (var i = 1; i < tr.length; i++) {
            var tdText = tr[i].getElementsByTagName("td")[1].textContent.toUpperCase(); // Nombre
            var tdTel = tr[i].getElementsByTagName("td")[2].textContent.toUpperCase();  // Teléfono
            var cellStatus = tr[i].getElementsByTagName("td")[4].textContent.toUpperCase().trim();

            var matchesText = (tdText.indexOf(input) > -1 || tdTel.indexOf(input) > -1);
            var matchesStatus = (statusFilter === "TODOS" || statusFilter === cellStatus);

            tr[i].style.display = (matchesText && matchesStatus) ? "" : "none";
        }
    }
</script>
</body>
</html>