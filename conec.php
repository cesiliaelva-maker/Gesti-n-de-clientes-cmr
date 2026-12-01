<?php
/** Conexión a MySQL para el entorno local de XAMPP. */
$conexion = mysqli_connect('localhost', 'root', '', 'proyecto_cmr');
if (!$conexion) {
    error_log('Error MySQL: ' . mysqli_connect_error());
    http_response_code(500);
    exit('No se ha podido conectar a la base de datos.');
}
mysqli_set_charset($conexion, 'utf8mb4');
