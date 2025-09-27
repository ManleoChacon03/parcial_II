<?php
require_once "config.php";

// Encabezados para forzar la descarga del archivo
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=solicitudes.csv');

// Crear un puntero de archivo conectado a la salida
$output = fopen('php://output', 'w');

// Escribir la fila de encabezados en el CSV
fputcsv($output, array('ID', 'Carne', 'Nombre Completo', 'Apellidos', 'Facultad', 'DPI', 'NIT', 'Email Personal', 'Fecha Solicitud'));

// Obtener los datos de la base de datos
$sql = "SELECT e.id, e.carne, e.nombre_completo, e.apellidos, f.nombre as facultad_nombre, e.dpi, e.nit, e.email_personal, e.fecha_solicitud
        FROM estudiantes e 
        LEFT JOIN facultades f ON e.facultad_id = f.id";
$result = mysqli_query($link, $sql);

// Recorrer los resultados y escribirlos en el CSV
while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, $row);
}

fclose($output);
mysqli_close($link);
exit();
?>