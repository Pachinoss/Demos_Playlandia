# Funciones conservadas en la migración

## Selección de planes

La portada presenta la identidad Estudio en azul tinta y turquesa, una fotografía real de la jirafa e ilustraciones geométricas originales. Los botones llevan a dos demos distintas dentro de la misma aplicación. El panel tiene cabecera superior y navegación clara; los indicadores forman una banda de métricas. Las sesiones se presentan como pases con cronómetro, las mesas como fichas numeradas y los pedidos como comandas. El resumen prioriza próximas salidas y acciones frecuentes; la carta QR agrupa productos con iconos SVG por categorías. Se conservan las reglas funcionales descritas a continuación.

## Funciones comunes

El resumen muestra niños jugando, plazas disponibles sobre un aforo de 25, familias presentes, avisos y actividad reciente. Se actualiza automáticamente cada quince segundos mientras está visible. En el Profesional añade la situación de las mesas. El Básico no presenta gestión de cafetería.

En Familias, el personal busca por familia, adulto, niño, teléfono o correo; crea fichas y edita responsables, contacto, niños, fechas de nacimiento y observaciones. Las fichas creadas desde el portal familiar aparecen en el mismo listado. No puede quitarse de una ficha un niño que siga jugando.

En Sesiones se elige la familia, un niño disponible y su duración. El servidor impide entradas duplicadas y superar 25 niños. El cronómetro marca los últimos cinco minutos y el tiempo excedido; el personal puede ampliar de 15 en 15 minutos hasta el límite existente de ocho horas. Registrar la salida termina la sesión y la incorpora al historial. Los horarios se presentan en la zona de Madrid.

El historial permite filtrar por búsqueda y fecha, y descargar CSV. La administración permite crear y editar personas del equipo, asignar Responsable o Empleado y activar o desactivar el acceso. Debe permanecer al menos un responsable activo. El empleado no puede administrar el equipo; en el Profesional tampoco cambia el catálogo ni consulta estadísticas.

## Espacio de familias en ambos planes

Una familia puede registrarse con nombre, adulto responsable, teléfono, correo, contraseña y sus niños. El personal ve esa ficha. La familia inicia sesión con su correo y solo consulta sus propios datos; los planes conservan cuentas independientes.

El registro por sí solo no inicia el juego ni garantiza una plaza. Cuando el personal confirma la entrada, la familia ve la hora de entrada, la salida prevista y el tiempo restante. El portal actualiza los datos cada diez segundos mientras está visible y dispone de actualización manual. La salida real aparece en el historial cuando el personal finaliza la sesión.

La familia solicita quince minutos adicionales desde una sesión activa. Solo puede mantener una petición pendiente por sesión. El personal la aprueba o rechaza desde Sesiones; únicamente la aprobación cambia la salida prevista. Al terminar la sesión se cancelan las peticiones pendientes.

Las contraseñas se guardan como hashes. Hay protección CSRF en los cambios y un bloqueo temporal tras cinco intentos de acceso fallidos. Cerrar sesión termina el acceso al portal de ese plan.

## Funciones adicionales del Profesional

**Mesas:** permite filtrar libres u ocupadas. El responsable puede añadir mesas, indicar sus plazas, descargar sus códigos QR y retirar mesas libres. La retirada desactiva el QR y conserva el registro para el historial. Cada mesa se vincula a una cuenta; una familia no puede ocupar dos mesas simultáneamente. No se libera una mesa con sesiones activas, pedidos pendientes o saldo por pagar. Al liquidar el saldo se libera automáticamente; los cobros parciales mantienen la mesa ocupada.

**Productos:** el responsable crea y edita nombre, categoría, precio, ilustración y disponibilidad. Un producto no disponible deja de poder pedirse. Los pedidos conservan el precio que tenían al crearse.

**Pedidos:** se elige una mesa ocupada y productos con cantidades y una nota opcional. El pedido pasa por pendiente, preparando, listo y servido. El personal puede consultar también los pedidos servidos. Los importes se calculan en PHP a partir del catálogo, no del importe enviado por el navegador.

**Cuentas:** agrupa las consumiciones y las estancias finalizadas de cada familia. Se puede registrar todo el saldo, dividirlo por partes pendientes o indicar un importe parcial, en efectivo o tarjeta. Los cálculos usan céntimos enteros para cuadrar la última parte. No permite cobrar más que el saldo ni cobrar mientras queden niños jugando o pedidos sin servir. Los cobros quedan en un historial exportable y tienen un justificante imprimible de demostración.

**Estadísticas:** compara hoy, los últimos siete días o los últimos treinta; muestra cobros registrados, visitas, cobro medio, ocupación actual, evolución diaria y productos de pedidos servidos. Permite exportar CSV. Los pedidos pendientes no se consideran ingresos cobrados.

## Continuidad de los datos

La conexión MySQL utiliza los registros actuales sin volver a crearlos. Los cambios del Básico no alteran el documento del Profesional. Las pruebas incluidas utilizan datos ficticios temporales y comprueban la traducción reversible del formato anterior, incluidos contraseñas y estados.

Se mantienen la selección de rol de demostración y el registro interno de cobros. No se procesan pagos bancarios, facturación fiscal, correos o recuperación de contraseñas.

## Reservas, QR y avisos

Los dos planes permiten solicitar la reserva del local desde la portada y el espacio familiar, sin exigir registro. Se recogen contacto, asistentes, inicio, fin y detalles. Las solicitudes pendientes bloquean el tramo del local para evitar solapamientos; el personal confirma o cancela en Reservas del local. La confirmación se acuerda por teléfono. No inicia sesiones de juego.

El calendario de nacimientos y reservas usa Flatpickr local, en español y con el turquesa y la tipografía de la página. La contraseña de registro admite desde ocho caracteres, con un máximo de 72 bytes por el algoritmo de hash.

En Profesional, el responsable genera y descarga los QR desde Mesas o accede desde Administración. La dirección pública introducida debe ser accesible desde el móvil: no imprimir enlaces con localhost para otros dispositivos. El QR funciona desde la cámara del teléfono o el escáner del portal (cámara en HTTPS, o foto del QR). Abre la carta y ofrece registro o acceso sin impedir el pedido como invitado. Al entrar o registrarse, se conserva el enlace a la carta en el espacio familiar.

El QR identifica la mesa y sus pedidos se añaden a la cuenta actual de esa mesa. Si está libre, el primer pedido crea la cuenta de invitado o asigna la familia autenticada. No se muestran datos familiares al invitado. Una familia autenticada no puede pedir en la mesa de otra cuenta. Los precios se verifican en el servidor y las páginas de pedidos abiertas antes de un cambio de ocupación deben recargarse. Los QR son enlaces públicos para colocar físicamente en las mesas; conviene supervisar los pedidos recibidos.

Todas las pantallas del personal consultan solicitudes de tiempo, pedidos nuevos y reservas cada segundo. Los avisos aparecen sin recargar y disparan la actualización de los listados visibles. Este mecanismo depende de tener el panel abierto, conexión y de que el navegador no suspenda la pestaña; no es una notificación push con la aplicación cerrada. Los fallos de conexión se indican y se reintentan.

El responsable elige y prueba el sonido en Administración; queda guardado por plan. Cada dispositivo debe pulsar Activar sonido una vez para cumplir la política de reproducción del navegador. La elección de activación se conserva durante la sesión de la pestaña; si el navegador bloquea el audio, se ofrece reactivarlo. El paquete Interface Sounds 1.0 de Kenney (CC0) se descarga y conserva completo en public/sonidos, con su licencia, desde https://opengameart.org/content/interface-sounds. Las bibliotecas de QR, escáner y calendario se sirven localmente desde public/vendor.
