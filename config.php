<?php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Por defecto en XAMPP
define('DB_PASSWORD', '');     // Por defecto en XAMPP
define('DB_NAME', 'universidad_gmg');

// Intentar conectar a la base de datos MySQL
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Verificar la conexión
if($link === false){
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}
?>