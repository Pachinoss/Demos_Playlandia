# Entrega local de PlaylandiaCafe2

Esta propuesta se entrega para demostrar y revisar el diseño. No se ha desplegado en ningún hosting ni se han modificado datos reales.

Para usarla localmente sigue el README. La configuración predeterminada es JSON y no contiene credenciales privadas. `tools/demo.php` fuerza explícitamente el entorno de demostración y JSON.

Se conserva el adaptador MySQL compatible con `demo_environments`, pero no se ha configurado ni probado una conexión real en esta propuesta. Una futura publicación requiere concretar el entorno y la autenticación del personal, configurar la conexión de forma privada y verificarla desde el hosting.

El `.htaccess` conserva la protección de configuración, almacenamiento y código privado. Apache requiere `mod_rewrite` y permitir sus reglas. Los recursos están preparados para ejecutarse en una subcarpeta, como `/Proyectos/PlaylandiaCafe2/`.

No distribuyas `node_modules`, resultados de pruebas, datos locales ni sesiones. No existe un ZIP de producción generado para esta propuesta.
