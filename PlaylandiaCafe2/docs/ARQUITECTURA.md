# Migración de Playlandia Café

Decisiones confirmadas por el usuario:

- PHP genera las vistas HTML; JavaScript nativo gestiona las interacciones y actualizaciones.
- Se eliminan React y Vite de esta versión.
- Se conservan las funciones y el diseño de ambos planes, incluida el área de familias.
- Se reutiliza la base actual, conservando sus familias, sesiones y cuentas registradas.
- Todo el trabajo de la migración se guarda dentro de `PlaylandiaCafe/`.
- Carpetas en inglés; clases, métodos, documentación y textos de la interfaz en español.
- Controladores, modelos, vistas y recursos directamente en la raíz del proyecto.
- Clases pequeñas y responsabilidades explícitas.

## Organización MVC

```text
PlaylandiaCafe/
  controllers/    Reciben peticiones y seleccionan respuestas o vistas.
  models/         Preparan consultas y datos de cada módulo.
  views/          Plantillas HTML de PHP y fragmentos reutilizables.
    components/   Campos, botones y elementos compartidos.
    layouts/      Estructura común de cada experiencia.
    family/       Espacio privado de las familias.
    staff/        Pantallas del personal.
  services/       Aplican las reglas de negocio y coordinan las operaciones.
  repositories/   Persistencia con MySQL/PDO o JSON local, detrás de un contrato.
  core/           Rutas, sesiones, respuestas, validación y carga de clases.
  config/         Configuración de ejemplo y archivo privado de conexión.
  assets/         Recursos públicos compilados, con css/, js/ e images/.
  resources/      Fuentes de estilos Tailwind.
  data/           Ejemplos ficticios para las demos.
  storage/        Datos locales y sesiones; nunca públicos.
  tests/          Comprobaciones de reglas, rutas y flujos completos.
  tools/          Enrutador de demostración local.
  docs/           Arquitectura, instalación y correspondencia funcional.
  index.php       Entrada de las peticiones web.
  iniciar.php     Configuración y carga de clases.
  enrutador.php   Soporte del servidor local de PHP.
```

Las vistas no acceden a la base de datos ni deciden permisos. Los controladores validan acceso y CSRF antes de llamar a servicios. Los servicios no construyen HTML. El contrato del repositorio permite verificar las mismas reglas con datos temporales sin tocar la web publicada.

`iniciar.php` relaciona los espacios de nombres PHP con las carpetas en minúsculas. `index.php` sirve únicamente archivos de `assets/` y las rutas de la aplicación. El `.htaccess` protege las carpetas privadas cuando se despliega en Apache; el enrutador local pasa todas las peticiones por el mismo punto de entrada.

## Compatibilidad con la aplicación actual

Se mantiene la tabla `demo_environments`, con las columnas `plan`, `state` y `updated_at`. Los valores `basico` y `profesional` identifican documentos diferentes dentro de la misma base de datos. No se propone una segunda base ni se cambian los identificadores existentes.

`AdaptadorEstado` convierte los nombres del documento actual a nombres españoles al leer y los devuelve a su formato original al guardar. También traduce roles y estados. Conserva los campos que no conoce. Las contraseñas de las familias conservan sus hashes; no se regeneran cuentas ni se importan sesiones del navegador anterior.

Consultar MySQL solo ejecuta `SELECT`. Las escrituras bloquean exclusivamente la fila del plan mediante `SELECT ... FOR UPDATE` y usan una transacción PDO. Una excepción revierte la operación completa. No hay instrucciones para borrar, recrear tablas o sustituir registros por datos ficticios. Si falta un plan, se informa del error y se requiere revisar la base actual.

Esta propuesta no incluye `config/local.php` ni credenciales privadas. Utiliza JSON local. El adaptador MySQL permanece compatible con la aplicación existente, sin conexión real configurada. El código no depende de ninguna carpeta de la versión React ni de `PlaylandiaCafe` para ejecutarse.

Durante las pruebas se fuerza el repositorio JSON y una carpeta temporal. La web publicada y su base no se han modificado.

## Límites de cada capa

Los controladores comprueban plan y rol; los cambios también vuelven a comprobar al usuario dentro de la transacción. Los servicios validan aforo, pertenencia de niños, pedidos y saldo. Las vistas reciben datos preparados y usan componentes para campos, botones, cronómetros y ventanas. Los módulos JavaScript añaden interacciones a formularios HTML reales.

Las respuestas de formularios usan JSON cuando el navegador lo solicita y redirecciones 303 en el resto de los casos. Las actualizaciones periódicas reciben fragmentos HTML renderizados por PHP. No hay una segunda implementación de las reglas de negocio en JavaScript.

Se conservan los límites funcionales de las demos: el cambio de rol del personal es un acceso de demostración; los cobros son registros internos, sin pasarela bancaria. El acceso familiar sí usa correo y contraseña, aislamiento por familia, CSRF y limitación de intentos.
