<?php
// Incluir el archivo de configuración de la base de datos
require_once "config.php";

$mensaje = "";
$tipo_mensaje = "";

// Mostrar mensaje de éxito si venimos de una redirección
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    $mensaje = "¡Solicitud enviada con éxito! Recibirás una respuesta en tu correo personal.";
    $tipo_mensaje = "success";
}

// Procesar datos del formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Recoger y validar datos del formulario
    $tipo_usuario = trim($_POST["tipoUsuario"]);
    $carneParte1 = trim($_POST["carneParte1"]);
    $carneParte2 = trim($_POST["carneParte2"]);
    $carneParte3 = trim($_POST["carneParte3"]);
    $carne = $carneParte1 . "-" . $carneParte2 . "-" . $carneParte3;

    $nombre_completo = trim($_POST["nombreCompleto"]);
    $apellidos = trim($_POST["apellidos"]);
    $dpi = trim($_POST["dpi"]);
    $nit = trim($_POST["nit"]);
    $email_personal = trim($_POST["emailPersonal"]);
    $otro_email = trim($_POST["otroEmail"]);
    $telefono_movil = trim($_POST["telefonoMovil"]);
    $otro_telefono_movil = trim($_POST["otroTelefonoMovil"]);
    $facultad_id = $_POST["facultad_id"];
    $dpi_adjunto_path = "";

    // Validaciones básicas
    if (empty($carneParte1) || empty($carneParte2) || empty($carneParte3) || empty($nombre_completo) || empty($apellidos) || empty($facultad_id)) {
        $mensaje = "Por favor, completa todos los campos obligatorios (*).";
        $tipo_mensaje = "danger";
    } elseif (empty($email_personal) || !filter_var($email_personal, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El Email personal es obligatorio y debe ser una dirección válida.";
        $tipo_mensaje = "danger";
    }

    // 2. Manejo de la subida del archivo DPI
    if (empty($mensaje) && isset($_FILES["dpiAdjunto"]) && $_FILES["dpiAdjunto"]["error"] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $nombre_archivo = basename($_FILES["dpiAdjunto"]["name"]);
        $extension_archivo = strtolower(pathinfo($nombre_archivo, PATHINFO_EXTENSION));
        $peso_maximo = 2 * 1024 * 1024; // 2MB
        $new_file_name = uniqid('dpi_') . '.' . $extension_archivo;
        $target_file = $target_dir . $new_file_name;
        $permitidos = array("jpg", "jpeg", "png", "pdf");

        if (!in_array($extension_archivo, $permitidos)) {
            $mensaje = "Solo se permiten archivos JPG, JPEG, PNG y PDF.";
            $tipo_mensaje = "danger";
        } elseif ($_FILES["dpiAdjunto"]["size"] > $peso_maximo) {
            $mensaje = "El archivo DPI es demasiado grande (máximo 2MB).";
            $tipo_mensaje = "danger";
        } elseif (move_uploaded_file($_FILES["dpiAdjunto"]["tmp_name"], $target_file)) {
            $dpi_adjunto_path = $target_file;
        } else {
            $mensaje = "Hubo un error al subir el archivo DPI.";
            $tipo_mensaje = "danger";
        }
    }

    // 3. Verificar si el carné ya existe y luego insertar
    if (empty($mensaje)) {
        $sql_verificar = "SELECT id FROM estudiantes WHERE carne = ?";
        if ($stmt_verificar = mysqli_prepare($link, $sql_verificar)) {
            mysqli_stmt_bind_param($stmt_verificar, "s", $carne);
            mysqli_stmt_execute($stmt_verificar);
            mysqli_stmt_store_result($stmt_verificar);

            if (mysqli_stmt_num_rows($stmt_verificar) > 0) {
                $mensaje = "Ya existe una solicitud registrada con este número de carné.";
                $tipo_mensaje = "danger";
            } else {
                // Si no existe, procedemos con la inserción
                $sql_insert = "INSERT INTO estudiantes (tipo_usuario, carne, nombre_completo, apellidos, facultad_id, dpi, nit, email_personal, otro_email, telefono_movil, otro_telefono_movil, dpi_adjunto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                if ($stmt_insert = mysqli_prepare($link, $sql_insert)) {
                    mysqli_stmt_bind_param($stmt_insert, "ssssisssssss", $tipo_usuario, $carne, $nombre_completo, $apellidos, $facultad_id, $dpi, $nit, $email_personal, $otro_email, $telefono_movil, $otro_telefono_movil, $dpi_adjunto_path);
                    if (mysqli_stmt_execute($stmt_insert)) {
                        // Redirección para evitar reenvío del formulario (Patrón PRG)
                        header("location: index.php?status=success");
                        exit();
                    } else {
                        $mensaje = "Error al guardar la solicitud.";
                        $tipo_mensaje = "danger";
                    }
                    mysqli_stmt_close($stmt_insert);
                }
            }
            mysqli_stmt_close($stmt_verificar);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud de Cambio de Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center bg-primary text-white">
                        <h4>Solicitud de Cambio de Contraseña</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        if (!empty($mensaje)) {
                            echo '<div class="alert ' . ($tipo_mensaje == 'success' ? 'alert-success' : 'alert-danger') . '" role="alert">' . $mensaje . '</div>';
                        }
                        ?>
                        <div class="mb-3 text-center">
                            <a href="consultar.php" class="btn btn-info">Ver Todas las Solicitudes</a>
                        </div>
                        
                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="tipoUsuario" class="form-label">Tipo de Usuario</label>
                                <select class="form-select" id="tipoUsuario" name="tipoUsuario" required>
                                    <option value="Soy Estudiante" selected>Soy Estudiante</option>
                                </select>
                            </div>

                            <div class="row mb-3">
                                <label class="form-label">Carné (*)</label>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="carneParte1" placeholder="ej. 0900" maxlength="4" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="carneParte2" placeholder="ej. 21" maxlength="2" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="carneParte3" placeholder="ej. 12345" maxlength="5" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="nombreCompleto" class="form-label">Nombre Completo (*)</label>
                                <input type="text" class="form-control" id="nombreCompleto" name="nombreCompleto" required>
                            </div>

                            <div class="mb-3">
                                <label for="apellidos" class="form-label">Apellidos (*)</label>
                                <input type="text" class="form-control" id="apellidos" name="apellidos" required>
                            </div>

                            <div class="mb-3">
                                <label for="facultad" class="form-label">Facultad (*)</label>
                                <select class="form-select" id="facultad" name="facultad_id" required>
                                    <option value="" selected disabled>-- Seleccione una facultad --</option>
                                    <?php
                                    $sql_facultades = "SELECT id, nombre FROM facultades ORDER BY nombre ASC";
                                    if ($result_facultades = mysqli_query($link, $sql_facultades)) {
                                        while ($facultad = mysqli_fetch_assoc($result_facultades)) {
                                            echo '<option value="' . $facultad['id'] . '">' . htmlspecialchars($facultad['nombre']) . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="dpi" class="form-label">DPI</label>
                                    <input type="text" class="form-control" id="dpi" name="dpi">
                                </div>
                                <div class="col-md-6">
                                    <label for="nit" class="form-label">NIT</label>
                                    <input type="text" class="form-control" id="nit" name="nit">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="dpiAdjunto" class="form-label">Adjuntar DPI (max. 2MB)</label>
                                <input class="form-control" type="file" id="dpiAdjunto" name="dpiAdjunto" accept=".jpg,.jpeg,.png,.pdf">
                            </div>

                            <div class="mb-3">
                                <label for="emailPersonal" class="form-label">E-mail personal (*)</label>
                                <input type="email" class="form-control" id="emailPersonal" name="emailPersonal" required>
                            </div>
                            <div class="mb-3">
                                <label for="otroEmail" class="form-label">Otro e-mail personal (opcional)</label>
                                <input type="email" class="form-control" id="otroEmail" name="otroEmail">
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="telefonoMovil" class="form-label">Teléfono Móvil</label>
                                    <input type="text" class="form-control" id="telefonoMovil" name="telefonoMovil">
                                </div>
                                <div class="col-md-6">
                                    <label for="otroTelefonoMovil" class="form-label">Otro Teléfono Móvil (opcional)</label>
                                    <input type="text" class="form-control" id="otroTelefonoMovil" name="otroTelefonoMovil">
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg">Enviar Solicitud</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
<?php
// Cerrar la conexión principal si sigue abierta
if ($link) {
    mysqli_close($link);
}
?>