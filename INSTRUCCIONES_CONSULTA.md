# Consulta de clientes - Proyecto CMR

1. Copia la carpeta `proyecto-cmr` dentro de `C:\xampp\htdocs` (haz copia de seguridad de la original).
2. En XAMPP inicia Apache y MySQL.
3. Si no existe la base de datos, importa `bs.sql` desde http://localhost/phpmyadmin/.
4. Abre http://localhost/proyecto-cmr/ y pulsa **Clientes** o **Consultar clientes**.
5. La tabla está en `cliente/listar.php` (singular) y muestra los registros reales de `proyecto_cmr.clientes`.
6. Usa **Nuevo cliente** para abrir el modal. El formulario se envía a `registro.php` y regresa al inicio tras insertar.

Esta versión mantiene la interfaz y añade arreglos de rutas y guardado. No se ha probado contra tu servidor MySQL desde este entorno.

Nota de seguridad: es un proyecto local de aprendizaje. Antes de usar datos reales o publicarlo en internet incorpora autenticación, control de acceso, protección CSRF y credenciales de base de datos seguras.
