# Guía de Despliegue en Hosting (Gratuito o de Pago)

Este proyecto está configurado para funcionar tanto en **localhost (XAMPP/Laragon)** como en cualquier **hosting gratuito o de pago** (InfinityFree, Hostinger, cPanel, ByetHost, AwardSpace, etc.).

## 1. Base de datos (`prestamos.sql`)
1. Ingrese al panel de su hosting (cPanel / VistaPanel) y cree una nueva base de datos MySQL y un usuario con todos los privilegios.
2. Abra **phpMyAdmin** en su hosting e importe el archivo `prestamos.sql`.
   - `prestamos.sql` incluye todas las tablas del curso (`cliente`, `detalle`, `empresa`, `item`, `pago`, `prestamo`, `usuario`) **más la tabla `caja` con los 12 registros de prueba del segundo parcial**.
   - Usuario administrador por defecto incluido en `prestamos.sql`:
     - **Usuario:** `admin123`
     - **Contraseña:** verifique o registre uno nuevo desde la app o actualice la clave en BD.

## 2. Configuración de conexión (`config/SERVER.php`)
Abra `config/SERVER.php` y edite el bloque `else` (producción/hosting) con las credenciales que le entrega su proveedor de hosting:

```php
define("SERVER", "sqlXXX.infinityfree.com"); // Host MySQL del hosting
define("DB", "if0_XXXXXXXX_prestamos");      // Nombre de la base de datos
define("USER", "if0_XXXXXXXX");              // Usuario MySQL
define("PASS", "SU_CONTRASENA_MYSQL");       // Contraseña MySQL
```

En `localhost` o `127.0.0.1` el sistema usa automáticamente `localhost`, `prestamos`, `root`, `""`.

## 3. Configuración de URL (`config/APP.php`)
`config/APP.php` detecta automáticamente el protocolo (`http://` o `https://`), el dominio y la subcarpeta donde se aloje el proyecto (`SERVERURL`), compatible con proxies HTTPS de hostings gratuitos.
Si desea fijar una URL específica manualmente, descomente la línea `define("SERVERURL", "https://tudominio.com/");` al inicio de `config/APP.php`.

## 4. Rutas amigables (`.htaccess`)
El archivo `.htaccess` ya está preparado sin `RewriteBase` fijo para funcionar tanto en la raíz del dominio (`/`) como en subcarpetas (`/prestamos/`). Si su proveedor exige `RewriteBase /`, basta con descomentar esa línea en `.htaccess`.

## 5. Subida de archivos y entrega
1. Suba todo el contenido de la carpeta del proyecto (sin la carpeta `.git`) a `htdocs/` o `public_html/` en su hosting mediante Administrador de Archivos o FTP (FileZilla).
2. Comprima la carpeta del proyecto en `.zip` para la entrega en plataforma junto con el enlace público del hosting.
