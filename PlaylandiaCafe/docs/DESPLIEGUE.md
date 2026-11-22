# Publicar Playlandia Café

El archivo `PlaylandiaCafe-produccion.zip` contiene la web preparada para Apache y PHP 8.1 o posterior. No requiere Node ni ejecutar compilaciones en el hosting.

1. Guarda una copia de los archivos y de la base de datos del sitio actual.
2. Extrae el contenido del ZIP en la carpeta pública del dominio, sin añadir una carpeta contenedora. Incluye el archivo `.htaccess`.
3. El archivo privado `config/local.php` ya incluye la conexión MySQL proporcionada. No hay que importar los JSON de ejemplo ni crear o borrar tablas: se utiliza la tabla existente `demo_environments` y los documentos de los planes `basico` y `profesional`.
4. PHP necesita `mbstring`, `PDO` y `pdo_mysql`. Apache necesita `mod_rewrite` y permitir `.htaccess`. Permite a PHP escribir en `storage/sessions`.
5. Abre la portada y las dos demos. Comprueba el acceso familiar, la carta, los sonidos y una operación de prueba controlada. La conexión real a MySQL debe verificarse desde el hosting; la conexión desde este ordenador agotó el tiempo de espera.
6. Usa HTTPS para la cámara y el acceso familiar. En Mesas configura la dirección pública correcta antes de descargar e imprimir los QR. En cada dispositivo del personal pulsa Activar sonido.

El paquete utiliza MySQL y desactiva el cambio automático a datos JSON para conexiones locales. La carpeta de trabajo de XAMPP conserva esa facilidad para seguir probando las demos. No incluye sesiones ni datos generados durante las pruebas locales.

Se publica la aplicación de demostración actual: el entorno `demo` conserva el selector de rol del personal. No incorpora autenticación privada de empleados para la gestión de un establecimiento real. Los cobros son registros internos; no ejecutan cargos bancarios.

El ZIP contiene credenciales privadas de la base de datos. Una vez extraído, elimina el ZIP del alojamiento público. El `.htaccess` incluido bloquea el acceso web a configuración, almacenamiento y archivos ZIP.
