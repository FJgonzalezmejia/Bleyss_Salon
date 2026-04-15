<?php
$conexion = mysqli_connect("localhost", "root", "", "salonbleyss");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Cambiamos el nombre de la columna en el SELECT para que coincida con tu imagen
$query = "SELECT e.idEstilista, e.Nombre_estilista, e.Telefono_estilista, e.Estado, 
                 esp.Nom_especialidad, e.Especialidades_idEspecialidades 
          FROM Estilista e
          INNER JOIN Especialidades esp ON e.Especialidades_idEspecialidades = esp.idEspecialidades";

$resultado = mysqli_query($conexion, $query);

$query_esp = "SELECT idEspecialidades, Nom_especialidad FROM Especialidades WHERE Estado = 1";
$res_especialidades = mysqli_query($conexion, $query_esp);
?>