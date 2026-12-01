# Modal de clientes y tabla de registros

1. Haz copia de seguridad de `C:\xampp\htdocs\proyecto-cmr` antes de sustituir archivos.
2. Copia los archivos y carpetas de este `proyecto-cmr` al proyecto local. Conserva `img/logo.png` y otros datos propios.
3. En XAMPP, inicia Apache y MySQL. En phpMyAdmin importa `bs.sql` solo si la base de datos o tabla aun no existen. No borres tablas existentes.
4. Abre `http://localhost/proyecto-cmr/` y pulsa «Agregar cliente» o «Nuevo cliente». Se abrira el modal Bootstrap.
5. Rellena los campos y pulsa «Guardar cliente». `modal.php` envia POST a `registro.php`, que hace INSERT seguro en `proyecto_cmr.clientes` y vuelve a `index.php?registro=correcto`.
6. Debajo de «Accesos rapidos» veras los ultimos 10 clientes guardados; para buscar y consultar todos usa `http://localhost/proyecto-cmr/cliente/listar.php`.
7. Si no se abre el modal, comprueba que Bootstrap JS carga correctamente (necesita internet para jsDelivr). Si el registro no guarda, revisa que `conec.php` tiene las credenciales MySQL correctas y que existe la tabla `clientes`.
8. `conec.php` es la conexion principal; `cone.php` se incluye solo como alias para codigo anterior. No edites ambos.

**Advertencia:** orientado a pruebas en XAMPP local con datos ficticios. Para datos reales se requieren autenticacion, controles de acceso, proteccion CSRF y configuracion segura de la base de datos.
