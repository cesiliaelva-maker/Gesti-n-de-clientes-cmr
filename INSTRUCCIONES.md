# Proyecto CMR - modal de clientes corregido

## Cambios

- `modal.php`: ahora envía los datos a `registro.php`, que sí existe.
- `registro.php`: archivo PHP válido, validación básica y `INSERT` con consulta preparada.
- `conec.php`: conexión y codificación UTF-8 con control de errores.
- `index.php`: modal incluido una sola vez fuera del cuerpo principal; aviso al guardar; enlaces de **Nuevo cliente** abren el modal.
- `bs.sql`: conservado sin cambios.

## Probarlo en Windows con XAMPP

1. Conserva una copia de tu carpeta original `C:\xampp\htdocs\proyecto-cmr`.
2. Copia los archivos de esta versión corregida dentro de esa carpeta.
3. En XAMPP, inicia Apache y MySQL.
4. Abre http://localhost/phpmyadmin/ e importa `bs.sql` si la base de datos aún no existe.
5. Abre http://localhost/proyecto-cmr/ y pulsa **Agregar cliente**.
6. Completa los campos y pulsa **Guardar cliente**.
7. Comprueba en phpMyAdmin, base de datos `proyecto_cmr`, tabla `clientes`, que se guardó el registro.

## Limitaciones

- El acceso **Consultar clientes** apunta a `clientes/listar.php`, archivo que no existe en el ZIP original. No se ha creado porque esta corrección trata del registro con modal.
- Es una aplicación local de aprendizaje: antes de usarla públicamente, añade autenticación, protección CSRF y configuración segura de MySQL.
- `registro.php` utiliza `mb_strlen`; requiere la extensión `mbstring` de PHP (habitual en XAMPP).
