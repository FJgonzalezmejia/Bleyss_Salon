<?php
// Configuración de la base de datos
$servidor   = "localhost";
$usuario    = "root";
$contraseña = "";
$base_datos = "salonbleyss";

// Activamos el reporte de errores de MySQLi para que lance excepciones (necesario para el try-catch)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conexion = new mysqli($servidor, $usuario, $contraseña, $base_datos);
    $conexion->set_charset("utf8");

    // PRUEBA VISUAL:
    //echo "<div style='background: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb;'>
    //        ✅ ¡Conexión exitosa a la base de datos <strong>$base_datos</strong>!
    //    </div>";//

} catch (mysqli_sql_exception $e) {
    die("❌ Error: No se pudo conectar. " . $e->getMessage());
}
?>