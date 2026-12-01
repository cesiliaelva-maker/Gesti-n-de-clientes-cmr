<?php
/**
 * Recibe por POST los datos del modal e inserta un cliente.
 * No se incluyen datos enviados por el usuario directamente en el SQL.
 */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

require __DIR__ . '/conec.php';
mysqli_set_charset($conexion, 'utf8mb4');

$nombre = trim($_POST['nombre'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$direccion = trim($_POST['direccion'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($nombre === '' || (function_exists('mb_strlen') ? mb_strlen($nombre) : strlen($nombre)) > 150 || strlen($telefono) > 25 || strlen($direccion) > 255 || strlen($email) > 150 || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
    http_response_code(400);
    exit('Revisa los datos introducidos en el formulario.');
}

$consulta = mysqli_prepare($conexion, 'INSERT INTO clientes (nombre, telefono, direccion, email) VALUES (?, ?, ?, ?)');
if (!$consulta) {
    error_log('Error preparando INSERT: ' . mysqli_error($conexion));
    http_response_code(500);
    exit('No se ha podido preparar el registro.');
}
mysqli_stmt_bind_param($consulta, 'ssss', $nombre, $telefono, $direccion, $email);
if (!mysqli_stmt_execute($consulta)) {
    error_log('Error insertando cliente: ' . mysqli_stmt_error($consulta));
    http_response_code(500);
    exit('No se ha podido guardar el cliente.');
}
mysqli_stmt_close($consulta);
mysqli_close($conexion);
header('Location: index.php?registro=correcto', true, 303);
exit;
