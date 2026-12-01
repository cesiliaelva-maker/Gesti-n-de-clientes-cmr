


<?php
/**
 * Panel principal del CRM.
 * Recupera los 10 clientes mas recientes sin alterar el resto del diseno.
 */
$clientes_recientes = [];
$error_clientes = '';
try {
    require __DIR__ . '/conec.php';
    $sql_clientes = 'SELECT id, nombre, telefono, direccion, email, fecha_creacion FROM clientes ORDER BY id DESC LIMIT 10';
    $resultado_clientes = mysqli_query($conexion, $sql_clientes);
    if ($resultado_clientes === false) {
        throw new RuntimeException('No se pudo consultar la tabla clientes.');
    }
    $clientes_recientes = mysqli_fetch_all($resultado_clientes, MYSQLI_ASSOC);
    mysqli_free_result($resultado_clientes);
    mysqli_close($conexion);
} catch (Throwable $ex) {
    error_log('CRM - Clientes recientes: ' . $ex->getMessage());
    $error_clientes = 'No se pudieron cargar los clientes. Comprueba MySQL y la tabla clientes.';
}
function texto_cliente($valor): string {
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM Clientes | Panel principal</title>
    <style>
        :root {
            --fondo: #f3f6fb;
            --panel: #ffffff;
            --texto: #172033;
            --texto-suave: #788399;
            --primario: #3559e0;
            --primario-claro: #edf1ff;
            --borde: #e8ecf3;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--fondo);
            color: var(--texto);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        .aplicacion { min-height: 100vh; }

        .barra-lateral {
            position: fixed;
            inset: 0 auto 0 0;
            display: flex;
            flex-direction: column;
            width: 250px;
            padding: 26px 18px;
            background: var(--panel);
            border-right: 1px solid var(--borde);
        }

        .marca {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 30px;
            font-size: 17px;
            font-weight: 750;
            letter-spacing: -.3px;
        }

        .marca-icono {
            display: grid;
            width: 40px;
            height: 40px;
            place-items: center;
            border-radius: 13px;
            background: var(--primario);
            color: white;
            font-size: 19px;
        }

        .etiqueta-menu {
            margin: 0 10px 10px;
            color: #a0a8b8;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .menu { display: grid; gap: 6px; }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            border-radius: 10px;
            color: #68738a;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: background .18s ease, color .18s ease;
        }

        .menu a:hover { background: #f6f7fb; color: var(--texto); }
        .menu a.activo { background: var(--primario-claro); color: var(--primario); }
        .icono { width: 20px; text-align: center; font-size: 17px; }

        .ayuda {
            margin-top: auto;
            padding: 15px;
            border: 1px solid var(--borde);
            border-radius: 13px;
            color: var(--texto-suave);
            font-size: 12px;
            line-height: 1.6;
        }

        .ayuda strong { display: block; margin-bottom: 4px; color: var(--texto); font-size: 13px; }

        .contenido { min-height: 100vh; margin-left: 250px; }

        .barra-superior {
            display: flex;
            min-height: 76px;
            align-items: center;
            justify-content: space-between;
            padding: 0 38px;
            background: rgba(255,255,255,.85);
            border-bottom: 1px solid var(--borde);
        }

        .migas { color: var(--texto-suave); font-size: 13px; }
        .migas strong { color: var(--texto); font-weight: 650; }

        .usuario { display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 650; }
        .avatar {
            display: grid;
            width: 35px;
            height: 35px;
            place-items: center;
            border-radius: 50%;
            background: #e7ebff;
            color: var(--primario);
            font-weight: 750;
        }

        main { max-width: 1180px; margin: 0 auto; padding: 42px 38px; }

        .encabezado {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .sobretitulo { margin: 0 0 8px; color: var(--primario); font-size: 12px; font-weight: 750; letter-spacing: .8px; text-transform: uppercase; }
        h1 { margin: 0; font-size: clamp(27px, 4vw, 34px); letter-spacing: -1.1px; }
        .descripcion { margin: 9px 0 0; color: var(--texto-suave); font-size: 14px; }

        .boton {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 0 16px;
            border-radius: 9px;
            background: var(--primario);
            box-shadow: 0 5px 12px rgba(53,89,224,.18);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: transform .18s ease, background .18s ease;
        }

        .boton:hover { transform: translateY(-1px); background: #294bd0; }

        .tarjeta-bienvenida {
            display: flex;
            min-height: 190px;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            overflow: hidden;
            padding: 30px 34px;
            border-radius: 17px;
            background: linear-gradient(115deg, #263fae, #4668ed);
            color: white;
            box-shadow: 0 14px 30px rgba(49,75,180,.16);
        }

        .tarjeta-bienvenida h2 { margin: 0 0 10px; font-size: 22px; letter-spacing: -.5px; }
        .tarjeta-bienvenida p { max-width: 510px; margin: 0; color: #e0e6ff; font-size: 14px; line-height: 1.65; }
        .ilustracion { padding-right: 12px; font-size: 76px; opacity: .9; }

        .seccion-titulo { margin: 32px 0 15px; font-size: 16px; letter-spacing: -.2px; }
        .rejilla { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }

        .tarjeta {
            min-height: 145px;
            padding: 20px;
            border: 1px solid var(--borde);
            border-radius: 14px;
            background: var(--panel);
            text-decoration: none;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        a.tarjeta:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(28,42,75,.08); }
        .tarjeta-icono { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 11px; background: var(--primario-claro); color: var(--primario); font-size: 18px; }
        .tarjeta h3 { margin: 15px 0 6px; color: var(--texto); font-size: 14px; }
        .tarjeta p { margin: 0; color: var(--texto-suave); font-size: 12px; line-height: 1.5; }

        @media (max-width: 900px) {
            .barra-lateral { width: 215px; }
            .contenido { margin-left: 215px; }
            .barra-superior { padding: 0 24px; }
            main { padding: 32px 24px; }
            .rejilla { grid-template-columns: 1fr; }
        }

        @media (max-width: 620px) {
            .barra-lateral { position: static; width: auto; padding: 15px; border-right: 0; border-bottom: 1px solid var(--borde); }
            .marca { padding: 0 5px 14px; }
            .etiqueta-menu, .ayuda { display: none; }
            .menu { grid-template-columns: repeat(3, 1fr); }
            .menu a { justify-content: center; gap: 6px; padding: 10px 6px; font-size: 11px; }
            .icono { width: auto; }
            .contenido { margin-left: 0; }
            .barra-superior { min-height: 58px; padding: 0 18px; }
            main { padding: 27px 18px; }
            .encabezado { align-items: flex-start; flex-direction: column; }
            .tarjeta-bienvenida { min-height: 0; padding: 24px; }
            .ilustracion { display: none; }
        }
        /* Botón del menú que abre el formulario modal */
        .enlace-modal { display:flex; align-items:center; gap:10px; width:100%; padding:12px; border:0; background:transparent; color:inherit; font:inherit; cursor:pointer; text-align:left; }
        .enlace-modal:hover { background:var(--primario-claro); color:var(--primario); }
    
        /* Tabla de clientes: conserva los colores del panel y permite desplazamiento en moviles. */
        .clientes-panel { margin-top: 28px; background: #fff; border: 1px solid var(--borde); border-radius: 14px; padding: 22px; }
        .clientes-panel-cabecera { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom: 16px; }
        .clientes-panel-cabecera h2 { font-size: 19px; margin: 0; }
        .clientes-scroll { overflow-x: auto; }
        .clientes-tabla { width: 100%; border-collapse: collapse; text-align: left; }
        .clientes-tabla th, .clientes-tabla td { padding: 12px 13px; border-bottom: 1px solid var(--borde); font-size: 13px; vertical-align: top; overflow-wrap: anywhere; }
        .clientes-tabla th { background: #f8faff; color: #57657c; white-space: nowrap; }
        .clientes-tabla tbody tr:hover { background: #f8faff; }
        .clientes-mensaje { color: #66738b; padding: 12px 0; }
    </style>
 <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />


</head>
<body>
<div class="aplicacion">
    <aside class="barra-lateral">
        <div class="marca">
            <img src="img/logo.png" alt="" style="width:200px">    

        </div>

        <p class="etiqueta-menu">Menú principal</p>
        <nav class="menu" aria-label="Navegación principal">
            <a class="activo" href="index.php" aria-current="page"><span class="icono" aria-hidden="true">⌂</span>Inicio</a>
            <a href="cliente/listar.php"><span class="icono" aria-hidden="true">♙</span>Clientes</a>
            <button type="button" class="enlace-modal" data-bs-toggle="modal" data-bs-target="#modalId"><span class="icono" aria-hidden="true">＋</span>Nuevo cliente</button>
        </nav>


















        




        <div class="ayuda">
            <strong>Módulo de clientes</strong>
            Administra la información y los datos de contacto de tus clientes desde un solo lugar.
        </div>
    </aside>

    <div class="contenido">
        <header class="barra-superior">
            <div class="migas">CRM <span aria-hidden="true">/</span> <strong>Inicio</strong></div>
            <div class="usuario"><span class="avatar" aria-hidden="true">A</span><span>Administrador</span></div>
        </header>

        <main>
            <section class="encabezado">
                <div>
                    <p class="sobretitulo">Panel principal</p>
                    <h1>Gestión de clientes</h1>
                    <p class="descripcion">Organiza y consulta la información de tus clientes fácilmente.</p>
                </div>
                <button class="boton" type="button" data-bs-toggle="modal" data-bs-target="#modalId"><span aria-hidden="true">＋</span> Agregar cliente</button>



            </section>

            
            <?php if (($_GET['registro'] ?? '') === 'correcto'): ?>
                <div role="status" style="margin:14px 0;padding:14px;border-radius:8px;background:#e9f8ed;color:#166534;">Cliente registrado correctamente.</div>
            <?php endif; ?>

            <section class="tarjeta-bienvenida" aria-labelledby="bienvenida-titulo">
                <div>
                    <h2 id="bienvenida-titulo">Bienvenido a tu CRM</h2>
                    <p>Este es el espacio de trabajo para gestionar tus clientes. Puedes consultar el listado o registrar un nuevo contacto.</p>
                </div>
                <div class="ilustracion" aria-hidden="true">♧</div>
            </section>

            <h2 class="seccion-titulo">Accesos rápidos</h2>
            <section class="rejilla" aria-label="Accesos rápidos">
                <a class="tarjeta" href="cliente/listar.php">
                    <span class="tarjeta-icono" aria-hidden="true">♙</span>
                    <h3>Consultar clientes</h3>
                    <p>Revisa los clientes registrados en el sistema.</p>
                </a>
                <a class="tarjeta" href="#modalId" data-bs-toggle="modal" data-bs-target="#modalId">
                    <span class="tarjeta-icono" aria-hidden="true">＋</span>
                    <h3>Registrar cliente</h3>
                    <p>Añade los datos de un nuevo cliente.</p>
                </a>
                <div class="tarjeta">
                    <span class="tarjeta-icono" aria-hidden="true">▤</span>
                    <h3>Información organizada</h3>
                    <p>Mantén los datos de contacto accesibles desde un único módulo.</p>
                </div>
            </section>

            <!-- Listado resumido: muestra clientes reales guardados en MySQL. -->
            <section class="clientes-panel" aria-labelledby="titulo-clientes">
                <div class="clientes-panel-cabecera">
                    <h2 id="titulo-clientes">Clientes registrados</h2>
                    <a href="cliente/listar.php" class="boton">Ver todos los clientes</a>
                </div>
                <?php if ($error_clientes !== ''): ?>
                    <p class="clientes-mensaje" role="alert"><?= texto_cliente($error_clientes) ?></p>
                <?php elseif (!$clientes_recientes): ?>
                    <p class="clientes-mensaje">Todavia no hay clientes registrados. Pulsa «Agregar cliente» para crear el primero.</p>
                <?php else: ?>
                    <div class="clientes-scroll">
                        <table class="clientes-tabla">
                            <thead><tr><th>ID</th><th>Nombre</th><th>Telefono</th><th>Direccion</th><th>Email</th><th>Fecha de registro</th></tr></thead>
                            <tbody>
                                <?php foreach ($clientes_recientes as $cliente): ?>
                                <tr>
                                    <td><?= (int)$cliente['id'] ?></td>
                                    <td><?= texto_cliente($cliente['nombre']) ?></td>
                                    <td><?= texto_cliente($cliente['telefono']) ?></td>
                                    <td><?= texto_cliente($cliente['direccion']) ?></td>
                                    <td><?= texto_cliente($cliente['email']) ?></td>
                                    <td><?= texto_cliente($cliente['fecha_creacion']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>
</div>

<!-- Modal fuera del contenedor principal para evitar conflictos de diseño -->
<?php require __DIR__ . '/modal.php'; ?>

         <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
</body>
</html>

