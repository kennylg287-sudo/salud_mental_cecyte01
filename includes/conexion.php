<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "db_salud_mental_cecyte01";
$puerto = 3306;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $usuario, $contrasena, $base_datos, $puerto);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Error de conexión con MySQL: " . $e->getMessage());
}
?>
