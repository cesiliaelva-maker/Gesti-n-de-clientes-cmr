# Reparación del modal de clientes

1. Haz copia de seguridad de C:\xampp\htdocs\proyecto-cmr.
2. Sustituye los archivos del proyecto por los de esta carpeta solo después de comprobar las diferencias.
3. Inicia Apache y MySQL desde XAMPP.
4. Importa `bs.sql` en phpMyAdmin si aún no existe la tabla `clientes`.
5. Abre http://localhost/proyecto-cmr/ y pulsa «Agregar cliente».
6. Guarda un cliente ficticio. Abre http://localhost/proyecto-cmr/cliente/listar.php para comprobar el registro.

Cambios: `index.php` sitúa una única inclusión del modal después del contenedor principal, `registro.php` evita depender de la extensión mbstring para validar nombre. Se conservan el diseño y las consultas preparadas.

Si el modal no abre, en el navegador usa F12 > Consola: comprueba si Bootstrap ha cargado y si hay errores de JavaScript. Para comprobar la inserción, revisa también la base de datos `proyecto_cmr` y su tabla `clientes`.
