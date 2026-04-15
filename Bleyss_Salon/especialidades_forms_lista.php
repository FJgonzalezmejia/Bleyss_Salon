<?php 
include("conexion.php");
$query = "SELECT * FROM Especialidades";
$resultado = mysqli_query($conexion, $query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Especialidades - Bleyss Salón</title>
    <style>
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
        form input, form textarea { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid black; }
        .status-active { color: green; font-weight: bold; }
        .status-inactive { color: red; font-weight: bold; }
        .btn-edit { background: #007bff; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; border: none; cursor: pointer; }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="logo-area">Bleyss</div>
    <nav class="sidebar">
        <ul>
            <li><a href="dashboard.php" class="btn-menu">📊 Dashboard</a></li>
            <li><a href="citas_forms_lista.php" class="btn-menu">📅 Citas</a></li>
            <li><a href="clientes_forms_lista.php" class="btn-menu">👥 Clientes</a></li>
            <li><a href="servicios_forms_lista.php" class="btn-menu">✂️ Servicios</a></li>
            <li><a href="estilistas_forms_lista.php" class="btn-menu">👤 Estilistas</a></li>
            <li><a href="especialidades_forms_lista.php" class="btn-menu active">💅 Especialidades</a></li>
            <li><a href="usuarios_forms_lista.php" class="btn-menu">👥 Usuarios</a></li>
        </ul>
    </nav>

    <header class="header-panel">Gestión de Especialidades</header>

    <main class="main-content">
        <button class="btn-nuevo" onclick="abrirModal()">+ Nueva Especialidad</button>

        <table>
            <thead>
                <tr>
                    <th>Especialidad</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($fila = mysqli_fetch_assoc($resultado)) { ?>
                <tr>
                    <td><?php echo $fila['Nom_especialidad']; ?></td>
                    <td><?php echo $fila['Descrip_especialidad']; ?></td>
                    <td class="<?php echo ($fila['Estado'] == 1) ? 'status-active' : 'status-inactive'; ?>">
                        <?php echo ($fila['Estado'] == 1) ? "Activo" : "Inactivo"; ?>
                    </td>
                    <td style="display: flex; gap: 8px; justify-content: center; align-items: center; border: none;">
                        <button class="btn-edit" 
                            onclick="editarEspecialidad('<?php echo $fila['idEspecialidades']; ?>', '<?php echo $fila['Nom_especialidad']; ?>', '<?php echo $fila['Descrip_especialidad']; ?>')"
                            style="border: none; padding: 6px 12px; border-radius: 3px; cursor: pointer; background: #333; color: white;">
                            Editar
                        </button>
                        
                        <a href="especialidades_estado.php?id=<?php echo $fila['idEspecialidades']; ?>&estado=<?php echo $fila['Estado']; ?>" 
                        style="text-decoration: none; padding: 6px 12px; border-radius: 3px; color: white; background: <?php echo ($fila['Estado'] == 1) ? '#ff4d4d' : '#28a745'; ?>; font-size: 13px; font-weight: bold; display: inline-block;">
                        <?php echo ($fila['Estado'] == 1) ? "Desactivar" : "Activar"; ?>
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>
</div>

<div id="modalEspecialidad" class="modal">
    <div class="modal-content">
        <span style="float:right; cursor:pointer;" onclick="cerrarModal()">&times;</span>
        <h3 id="modalTitulo">Registrar Especialidad</h3><hr><br>
        <form action="especialidades_acciones.php" method="POST">
            <input type="hidden" name="id_especialidad" id="id_especialidad">
            
            <label>Nombre:</label>
            <input type="text" name="nom_especialidad" id="nom_especialidad" required>
            
            <label>Descripción:</label>
            <textarea name="descrip_especialidad" id="descrip_especialidad" rows="3"></textarea>
            
            <button type="submit" name="accion" id="btnGuardar" class="btn-nuevo" style="width:100%">Guardar</button>
        </form>
    </div>
</div>

<script>
    function abrirModal() {
        document.getElementById('modalEspecialidad').style.display = 'block';
        document.getElementById('modalTitulo').innerText = 'Registrar Especialidad';
        document.getElementById('id_especialidad').value = '';
        document.getElementById('nom_especialidad').value = '';
        document.getElementById('descrip_especialidad').value = '';
    }

    function editarEspecialidad(id, nombre, desc) {
        document.getElementById('modalEspecialidad').style.display = 'block';
        document.getElementById('modalTitulo').innerText = 'Editar Especialidad';
        document.getElementById('id_especialidad').value = id;
        document.getElementById('nom_especialidad').value = nombre;
        document.getElementById('descrip_especialidad').value = desc;
    }

    function cerrarModal() {
        document.getElementById('modalEspecialidad').style.display = 'none';
    }
</script>

</body>
</html>