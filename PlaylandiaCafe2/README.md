# Playlandia Café · Estudio

Segunda propuesta visual para Playlandia Café. Incluye **dos demos funcionales, Básico y Profesional**, con la estructura PHP MVC y las reglas del proyecto `PlaylandiaCafe`. El trabajo está contenido en `PlaylandiaCafe2`; el proyecto de referencia no se modifica.

## Abrir las demos

Con Apache de XAMPP iniciado: [http://localhost/Proyectos/PlaylandiaCafe2/](http://localhost/Proyectos/PlaylandiaCafe2/).

También puedes ejecutar desde esta carpeta:

```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8086 -t . tools/demo.php
```

Abre [http://127.0.0.1:8086/](http://127.0.0.1:8086/). Ctrl+C detiene ese servidor. Si el puerto está ocupado, utiliza otro libre.

No se necesita Node para utilizar la web: los estilos y bibliotecas ya están incluidos. PHP requiere 8.1 o posterior, `mbstring` y sesiones.

## Datos y acceso

Esta entrega utiliza JSON local, con datos ficticios independientes en `storage/data/basico.json` y `storage/data/profesional.json`. Se crean en la primera visita y persisten al recargar y reiniciar. Las sesiones PHP están en `storage/sessions`; la cookie `PLAYLANDIA_CAFE2` separa esta propuesta de la aplicación anterior. No se ha copiado la configuración privada MySQL ni se ha conectado con datos reales.

El personal dispone del selector de rol Responsable/Empleado de la demo original. Las familias se registran con correo y contraseña y solo consultan su propia ficha. El registro no inicia el tiempo de juego. Cada plan mantiene cuentas familiares independientes.

Los importes son ficticios. Los cobros registran operaciones internas sin realizar cargos bancarios ni emitir facturas fiscales. Se conserva el cálculo de juego existente: 6 € por bloque iniciado de 30 minutos al registrar la salida en Profesional.

## Funciones y rutas

| Ruta                        | Función                                                      |
| --------------------------- | ------------------------------------------------------------ |
| `/`                         | Bienvenida, demos y accesos familiares                       |
| `/{plan}`                   | Resumen de actividad, ocupación y próximas salidas           |
| `/{plan}/familias`          | Fichas de familias, responsables y niños                     |
| `/{plan}/sesiones`          | Entrada, cronómetro, ampliaciones y salida                   |
| `/{plan}/historial`         | Visitas y exportación CSV                                    |
| `/{plan}/reservas`          | Confirmación y cancelación de reservas                       |
| `/{plan}/reserva`           | Solicitud pública de reserva del local                       |
| `/{plan}/familia`           | Registro, acceso, tiempo de juego e historial familiar       |
| `/{plan}/administracion`    | Equipo, permisos y sonidos de aviso                          |
| `/profesional/mesas`        | Mesas y descarga de códigos QR                               |
| `/profesional/carta?qr=…`   | Carta por categorías y pedidos desde la mesa                 |
| `/profesional/productos`    | Catálogo y disponibilidad                                    |
| `/profesional/pedidos`      | Preparación y servicio de pedidos                            |
| `/profesional/cuentas`      | Juego, consumiciones, cobros parciales, división e impresión |
| `/profesional/estadisticas` | Periodos de 1, 7 y 30 días y exportación                     |

`{plan}` es `basico` o `profesional`. Los permisos de plan y rol se validan en PHP.

## Diseño y estructura

PHP genera el HTML; JavaScript nativo gestiona formularios, cronómetros, QR y actualizaciones. Tailwind CSS se conserva. Las carpetas `controllers/`, `models/`, `views/`, `services/`, `repositories/`, `core/`, `config/`, `assets/`, `resources/`, `data/`, `storage/`, `tests/` y `tools/` permanecen en la raíz.

La nueva portada está en `views/inicio.php`. La identidad común está en `assets/css/estudio.css`, con azul tinta, turquesa y bloques de color infantiles. La cabecera, navegación, indicadores, fichas de sesiones, mesas, comandas, formularios, carta y portal familiar tienen una presentación nueva. `npm run estilos` recompila Tailwind y conserva esta capa. Las ilustraciones originales están en `assets/images/jirafa.svg` y `assets/images/juego.svg`; los productos usan iconos SVG propios. `jirafa-local.jpg` es la fotografía aportada por el usuario y se muestra sin destacar rostros.

La referencia principal son las cuatro fotografías del local. Instagram bloqueó la lectura automatizada durante esta implementación; se incluye el enlace oficial y no se han inventado horarios, precios comerciales, reseñas ni contactos.

## Comprobaciones

```powershell
npm ci
npm run estilos
npm test
npm run test:navegador
```

Las pruebas de reglas y navegador usan almacenamiento temporal y no conectan con MySQL. Incluyen ambos planes, registro familiar, ampliaciones aprobadas, persistencia del tiempo al recargar, pedidos, cuentas, permisos, QR reales y formularios sin JavaScript. Se utiliza Chrome instalado; `PLAYWRIGHT_CHANNEL` permite elegir otro canal compatible.

Con la demo local arrancada en 8086:

```powershell
node tools/revisar-diseno.mjs
```

Comprueba 64 pantallas entre 320, 390, 820 y 1440 píxeles, imágenes, menú móvil, acceso por teclado y siete combinaciones de contraste. Para otra URL, define `PLAYLANDIA_URL`. Las capturas quedan en `tests/results/diseno/` y `tests/results/mejoras/`.

Consulta [el recorrido de presentación](docs/PRESENTACION.md) para enseñar ambas demos. Esta entrega no se ha publicado en el hosting.
