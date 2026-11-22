# Playlandia Café — PHP MVC

Migración independiente de la aplicación actual a **PHP, HTML, Tailwind CSS y JavaScript nativo**. Esta carpeta contiene todo el proyecto nuevo. No utiliza React, Vite, JSX ni un servidor Node para funcionar.

La aplicación anterior permanece fuera de esta carpeta y no se ha sustituido en el hosting.

## Probar en este ordenador

Con Apache de XAMPP iniciado, abre [la aplicación local](http://localhost/Proyectos/PlaylandiaCafe/). Las peticiones locales utilizan las demos persistentes en `storage/data/`, aunque la configuración privada contenga la conexión MySQL del hosting.

Como alternativa, abre PowerShell dentro de `C:\xampp\htdocs\Proyectos\PlaylandiaCafe` y ejecuta:

```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8085 -t . tools/demo.php
```

Abre [http://127.0.0.1:8085/](http://127.0.0.1:8085/). Detén el servidor con `Ctrl+C`. Si el puerto está ocupado, cambia `8085` por otro libre en el comando y en la dirección del navegador.

Este comando utiliza **datos ficticios locales** en `storage/data/`. No conecta con MySQL aunque exista configuración privada. Los cambios persisten entre reinicios y cada plan tiene su archivo propio. No hace falta ejecutar `npm run dev` ni compilar para ver la aplicación: el CSS ya está incluido.

## Conexión con los datos actuales

La opción confirmada es reutilizar la base de la web actual. La conexión privada está en `config/local.php`, excluida de Git. No la publiques ni la incluyas en archivos compartidos. En otra instalación puedes crear ese archivo tomando como modelo `config/local.php.example`.

En el hosting se utiliza el mismo MySQL y la misma tabla `demo_environments`. No hay que importar los JSON de ejemplo ni borrar tablas. Se conservan los documentos de ambos planes y las contraseñas de las cuentas familiares. `AdaptadorEstado` mantiene el formato que entiende la aplicación anterior.

Para ejecutar localmente con la configuración privada, en lugar de datos ficticios, puedes utilizar este servidor PHP. En Apache local hay que establecer explícitamente la variable de entorno `PLAYLANDIA_MVC_ALMACEN=mysql` para optar por MySQL:

```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8085 -t . enrutador.php
```

La base del hosting puede admitir conexiones exclusivamente desde su propio servidor. Si rechaza una conexión desde XAMPP, eso no demuestra que la conexión desde el hosting falle. Las pruebas automatizadas incluidas no abren MySQL ni modifican datos publicados. La conexión real desde el hosting queda pendiente de verificar al desplegar esta carpeta.

Ambas versiones leerían los mismos datos si las publicas simultáneamente con la misma configuración. Las sesiones de acceso son independientes: las familias volverán a iniciar sesión con su contraseña habitual.

## Pantallas y funciones

| Ruta                        | Función                                                                 |
| --------------------------- | ----------------------------------------------------------------------- |
| `/`                         | Selección de planes y acceso al espacio familiar                        |
| `/basico`, `/profesional`   | Ocupación, aforo, alertas y actividad                                   |
| `/{plan}/familias`          | Buscar, crear y editar familias y niños                                 |
| `/{plan}/sesiones`          | Entrada, cronómetro, ampliación, salida y solicitudes familiares        |
| `/{plan}/historial`         | Visitas terminadas, filtros y exportación CSV                           |
| `/{plan}/administracion`    | Equipo, roles y estado de acceso                                        |
| `/{plan}/familia`           | Registro, acceso privado, horarios, historial y solicitud de más tiempo |
| `/basico/reserva` y `/profesional/reserva` | Solicitar reserva del local sin registro                  |
| `/basico/reservas` y `/profesional/reservas` | Confirmar y cancelar reservas (personal)               |
| `/profesional/mesas`        | Asignar y liberar mesas; el responsable añade, retira y descarga QR      |
| `/profesional/carta?qr=…`   | Carta pública y pedidos por QR, con registro opcional                    |
| `/profesional/productos`    | Catálogo, categorías, precios y disponibilidad                          |
| `/profesional/pedidos`      | Consumiciones y estados de preparación                                  |
| `/profesional/cuentas`      | Juego y consumiciones, cobros parciales, división e impresión           |
| `/profesional/estadisticas` | Periodos de 1, 7 y 30 días; ingresos, visitas y productos               |

`{plan}` significa `basico` o `profesional`. El Básico bloquea también en el servidor los módulos exclusivos del Profesional. Los precios comerciales aparecen únicamente en la landing conservada de la aplicación anterior.

El [detalle funcional](docs/FUNCIONAMIENTO.md) explica los recorridos y sus límites. La [arquitectura](docs/ARQUITECTURA.md) explica cómo se organiza el código.

## Estructura

```text
PlaylandiaCafe/
  controllers/    Peticiones, permisos y respuestas
  models/         Consultas y preparación de datos
  views/          HTML con components/, layouts/, family/ y staff/
  services/       Reglas de familias, sesiones, pedidos y cobros
  repositories/   Contrato de persistencia, MySQL y JSON
  core/           Rutas, sesión, validación y renderizado
  config/         Configuración y archivo privado local
  assets/         Imágenes, CSS compilado y JavaScript
  resources/      Fuente de Tailwind
  data/           Datos ficticios de las demos
  storage/        Datos y sesiones locales privados
  tools/          Enrutador de demostración local
  tests/          Comprobaciones PHP y del navegador
  docs/           Arquitectura y funcionamiento
  index.php       Entrada de la web
  iniciar.php     Configuración y carga de clases
  enrutador.php   Enrutador para el servidor local de PHP
```

Las carpetas principales están directamente en la raíz, sin carpetas contenedoras intermedias. Sus nombres están en inglés y minúsculas. Los espacios de nombres PHP conservan la forma `Playlandia\Controllers`, `Playlandia\Models`, etc.; el cargador de clases los relaciona con su carpeta. Las clases, los métodos, los archivos y los textos de la aplicación siguen en español. Las rutas de las pantallas conservan sus nombres, como `/basico/familias`. Se mantienen nombres originales de campos dentro del adaptador de compatibilidad, identificadores de recursos y clases CSS para conservar los datos y el diseño.

Todos los recursos que utiliza la interfaz están incluidos dentro de `PlaylandiaCafe/assets/`: `images/` contiene la fotografía `cafe.jpg` y la jirafa `jirafa.svg`; `css/` contiene los estilos compilados de Tailwind; `js/` contiene los módulos JavaScript. Los iconos SVG se generan desde el código local de las vistas y de `core/ayudas.php`. Las rutas apuntan a estos recursos de la carpeta nueva, sin depender de los archivos de la aplicación anterior.

## Estilos y pruebas

Requisitos de ejecución: PHP **8.1 o posterior**, `mbstring`, sesiones y, para MySQL, `pdo_mysql`. Apache necesita `mod_rewrite` y permiso para aplicar `.htaccess`. Node y npm solo hacen falta para trabajar sobre los estilos o ejecutar las pruebas del navegador.

```powershell
npm ci
npm run estilos
npm test
npm run test:navegador
```

`npm run estilos:vigilar` recompila el CSS al editarlo. `npm test` comprueba la sintaxis PHP y las reglas de negocio. En un sistema donde PHP no esté en el PATH puedes indicar su ubicación con `$env:PHP_BIN`.

Las pruebas de navegador utilizan Chrome instalado. Para otro canal compatible, define `$env:PLAYWRIGHT_CHANNEL`. Se inicia un servidor con un puerto libre, se usan datos temporales y se detiene al finalizar. Las capturas se guardan en `tests/results/`.

## Despliegue en Apache

1. Haz una copia de seguridad de la base actual antes de un despliegue real.
2. Configura la raíz del sitio en `PlaylandiaCafe`, o sube el contenido de esa carpeta a la raíz del hosting, conservando su estructura.
3. Incluye `index.php` y el `.htaccess` de la raíz. Apache debe aplicar ese archivo: bloquea el acceso web a controladores, modelos, vistas, configuración, sesiones y demás carpetas privadas, y dirige las peticiones a PHP. No subas `node_modules`, resultados de pruebas ni archivos temporales de `storage`.
4. Configura `config/local.php` de forma privada con la conexión actual. No importes los datos ficticios sobre la base existente.
5. Permite que PHP escriba en `storage/sessions`. Si se utiliza MySQL, no necesita escribir en `storage/data`.
6. Comprueba la landing, ambos paneles, el acceso de una familia existente y las restricciones de carpetas privadas. Los recursos CSS, JS e imágenes ya están preparados en `assets`.

Con Apache, las rutas funcionan en la raíz de un dominio o en una subcarpeta cuyo servidor respete los `.htaccess` incluidos. Para probar al lado de la versión React usa el servidor local indicado arriba: el `.htaccess` del proyecto anterior puede interceptar una subcarpeta nueva.

No se ha publicado esta migración ni se han modificado los datos del hosting durante el desarrollo.

## Alcance conservado de las demos

El personal entra mediante el **selector de rol de demostración**, igual que en la versión anterior. Los permisos se validan en PHP, pero ese selector no es una autenticación de empleados para un negocio real. Al configurar un entorno distinto de `demo`, el acceso rápido queda bloqueado; no se inventa un sistema de contraseñas de empleados.

El espacio familiar sí dispone de registro e inicio de sesión con contraseña protegida. Crear una cuenta no reserva plaza ni inicia una sesión infantil. Las ampliaciones requieren aprobación del personal.

Los cobros son registros internos de demostración y no ejecutan cargos bancarios ni generan facturas fiscales. Se conserva el cálculo existente del tiempo de juego, 6 € por bloque iniciado de 30 minutos, al registrar la salida en el Profesional. No se ha definido una tarifa comercial nueva.
