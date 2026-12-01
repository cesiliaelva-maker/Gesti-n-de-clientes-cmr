<?php
/**
 * ARCHIVO: clientes/listar.php
 * FUNCIÓN: Consultar y buscar los clientes registrados en MySQL.
 * NOTA: No modifica ni elimina registros.
 */
require __DIR__ . '/../conec.php';

// Buscar por nombre, teléfono o email. Se utiliza consulta preparada.
$busqueda = trim($_GET['buscar'] ?? '');
if (strlen($busqueda) > 150) {
    $busqueda = substr($busqueda, 0, 150);
}

if ($busqueda !== '') {
    $sql = 'SELECT id, nombre, telefono, direccion, email, fecha_creacion
            FROM clientes
            WHERE nombre LIKE ? OR telefono LIKE ? OR email LIKE ?
            ORDER BY id DESC';
    $consulta = mysqli_prepare($conexion, $sql);
    $patron = '%' . $busqueda . '%';
    mysqli_stmt_bind_param($consulta, 'sss', $patron, $patron, $patron);
} else {
    $sql = 'SELECT id, nombre, telefono, direccion, email, fecha_creacion
            FROM clientes ORDER BY id DESC';
    $consulta = mysqli_prepare($conexion, $sql);
}
if (!$consulta || !mysqli_stmt_execute($consulta)) {
    error_log('Error al consultar clientes: ' . mysqli_error($conexion));
    http_response_code(500);
    exit('No se ha podido consultar la lista de clientes.');
}
$resultado = mysqli_stmt_get_result($consulta);
$clientes = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
mysqli_stmt_close($consulta);
mysqli_close($conexion);

// Evita que datos de clientes se interpreten como código HTML.
function escapar(?string $valor): string {
    return htmlspecialchars($valor ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Consultar clientes | Proyecto CMR</title>
  <style>
    :root{font-family:Inter,"Segoe UI",Arial,sans-serif;color:#172033;background:#f3f6fb}
    *{box-sizing:border-box}body{margin:0}a{color:#3559e0;text-decoration:none}
    header{background:#fff;border-bottom:1px solid #e8ecf3;padding:20px max(24px,calc((100vw - 1100px)/2))}
    .marca{font-weight:750;color:#172033}.marca span{color:#3559e0}
    main{max-width:1100px;margin:42px auto;padding:0 22px}
    .encabezado{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
    h1{margin:0 0 7px;font-size:30px}p{color:#788399;margin:0 0 24px}
    .boton{display:inline-block;padding:12px 17px;background:#3559e0;color:white;border-radius:8px;font-weight:650}
    .tarjeta{background:white;border:1px solid #e8ecf3;border-radius:12px;padding:22px;margin-top:22px}
    form{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}
    input{flex:1;min-width:220px;padding:11px 13px;border:1px solid #dce2ed;border-radius:8px;font:inherit}
    button{padding:11px 18px;border:0;border-radius:8px;background:#3559e0;color:#fff;cursor:pointer;font:inherit}
    .tabla-scroll{overflow-x:auto}table{width:100%;border-collapse:collapse;text-align:left}
    th,td{padding:13px 12px;border-bottom:1px solid #e8ecf3;font-size:14px;vertical-align:top}
    th{background:#f8faff;color:#57657c}td{overflow-wrap:anywhere}
    .ayuda{color:#788399;font-size:13px;margin:12px 0 0}
  </style>
</head>
<body>
<header><a class="marca" href="../index.php">Proyecto <span>CMR</span> · Gestión de Clientes</a></header>
<main>
  <div class="encabezado">
    <div><h1>Consultar clientes</h1><p>Listado de clientes registrados en la base de datos.</p></div>
    <a href="../index.php" class="boton">Volver al inicio</a>
  </div>
  <section class="tarjeta" aria-label="Listado de clientes">
    <form method="get" action="listar.php">
      <input type="search" name="buscar" maxlength="150" value="<?= escapar($busqueda) ?>" placeholder="Buscar por nombre, teléfono o email" aria-label="Buscar clientes">
      <button type="submit">Buscar</button>
      <?php if ($busqueda !== ''): ?><a href="listar.php" style="align-self:center">Limpiar búsqueda</a><?php endif; ?>
    </form>
    <div class="tabla-scroll">
      <table>
        <thead><tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Dirección</th><th>Email</th><th>Registro</th></tr></thead>
        <tbody>
        <?php if (!$clientes): ?>
          <tr><td colspan="6">No se han encontrado clientes.</td></tr>
        <?php else: ?>
          <?php foreach ($clientes as $cliente): ?>
            <tr>
              <td><?= (int)$cliente['id'] ?></td>
              <td><?= escapar($cliente['nombre']) ?></td>
              <td><?= escapar($cliente['telefono']) ?></td>
              <td><?= escapar($cliente['direccion']) ?></td>
              <td><?= escapar($cliente['email']) ?></td>
              <td><?= escapar($cliente['fecha_creacion']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
    <p class="ayuda"><?= count($clientes) ?> cliente(s) en el resultado. Esta pantalla es de solo consulta.</p>
  </section>
</main>
</body>
</html>
