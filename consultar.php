<?php
require_once "config.php";

// Lógica de filtrado (aunque solo hay un tipo, cumple el requisito)
$filtro_tipo = isset($_GET['tipo_usuario']) ? $_GET['tipo_usuario'] : '';
$sql = "SELECT e.*, f.nombre as facultad_nombre 
        FROM estudiantes e 
        LEFT JOIN facultades f ON e.facultad_id = f.id";

if (!empty($filtro_tipo)) {
    $sql .= " WHERE e.tipo_usuario = ?";
}

$stmt = mysqli_prepare($link, $sql);
if (!empty($filtro_tipo)) {
    mysqli_stmt_bind_param($stmt, "s", $filtro_tipo);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultar Solicitudes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Solicitudes Registradas</h2>
            <div>
                <a href="generar_pdf.php" class="btn btn-danger" target="_blank">Exportar a PDF</a>
                <a href="generar_excel.php" class="btn btn-success">Exportar a Excel</a>
            </div>
        </div>

       

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Carné</th>
                        <th>Nombre Completo</th>
                        <th>Facultad</th>
                        <th>Email Personal</th>
                        <th>Teléfono</th>
                        <th>Fecha Solicitud</th>
                        <th>DPI Adjunto</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['carne']); ?></td>
                                <td><?php echo htmlspecialchars($row['nombre_completo'] . ' ' . $row['apellidos']); ?></td>
                                <td><?php echo htmlspecialchars($row['facultad_nombre']); ?></td>
                                <td><?php echo htmlspecialchars($row['email_personal']); ?></td>
                                <td><?php echo htmlspecialchars($row['telefono_movil']); ?></td>
                                <td><?php echo htmlspecialchars($row['fecha_solicitud']); ?></td>
                                <td>
                                    <?php if (!empty($row['dpi_adjunto'])): ?>
                                        <a href="<?php echo htmlspecialchars($row['dpi_adjunto']); ?>" target="_blank">Ver Archivo</a>
                                    <?php else: ?>
                                        No adjunto
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">No hay solicitudes registradas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <a href="index.php" class="btn btn-secondary mt-3">Volver al Formulario</a>
    </div>
</body>
</html>
<?php
mysqli_stmt_close($stmt);
mysqli_close($link);
?>