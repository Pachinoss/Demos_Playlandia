<?php
use Playlandia\Models\Estado;
use Playlandia\Core\Sesion;
$pro = $plan === 'profesional';
$activas = Estado::sesionesActivas($estado);
$avisos = count(
    array_filter(
        $activas,
        fn(array $sesion): bool => strtotime(Estado::salidaPrevista($sesion)) - time() <= 300,
    ),
);
$solicitudesPendientes = count(
    array_filter(
        $estado['solicitudes'] ?? [],
        fn(array $solicitud): bool => $solicitud['estado'] === 'pendiente',
    ),
);
$enlaces = [
    ['', 'resumen', 'Resumen'],
    ['familias', 'familias', 'Familias'],
    ['sesiones', 'reloj', 'Sesiones infantiles'],
    ['historial', 'reloj', 'Historial de visitas'],
    ['reservas', 'reloj', 'Reservas del local'],
];
$cafeteria = [
    ['mesas', 'mesas', 'Mesas'],
    ['pedidos', 'pedidos', 'Pedidos'],
    ['cuentas', 'cuentas', 'Cuentas'],
];
if ($usuario['rol'] === 'responsable') {
    $cafeteria[] = ['productos', 'cafe', 'Productos'];
    $cafeteria[] = ['estadisticas', 'grafico', 'Estadísticas'];
}
$aviso = Sesion::consumirAviso();
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#1c3044" />
    <title><?php echo escapar($titulo); ?> · Playlandia Café</title>
    <link rel="icon" href="<?php echo escapar(url('assets/images/jirafa.svg')); ?>" />
    <link rel="stylesheet" href="<?php echo escapar(url('assets/css/aplicacion.css')); ?>" />
    <?php require __DIR__ . '/recursos.php'; ?>
    <script type="module" src="<?php echo escapar(url('assets/js/aplicacion.js')); ?>"></script>
  </head>
  <body data-notificaciones="<?= escapar(
      url($plan . '/notificaciones'),
  ) ?>" data-sonidos="<?= escapar(url('public/sonidos/kenney/Audio/')) ?>">
    <a class="skip-link" href="#contenido">Saltar al contenido</a>
    <div class="workspace">
      <div class="sidebar-backdrop" data-fondo-menu></div>
      <aside class="sidebar" id="menu-lateral">
        <div class="sidebar-logo">
          <?php echo componente('logotipo', ['pequeno' => true]); ?>
          <span class="workspace-label">CENTRO DE GESTIÓN</span>
          <button type="button" class="icon-btn mobile-close" data-cerrar-menu aria-label="Cerrar menú">
            <?php echo icono('cerrar', 20); ?>
          </button>
        </div>
        <div class="plan-switch">
          <span class="plan-dot"></span>
          <div>
            Plan <?php echo $pro ? 'Profesional' : 'Básico'; ?>
            <small>Entorno de demostración</small>
          </div>
          <?php echo insignia($pro ? 'PRO' : 'BÁSICO', $pro ? 'orange' : 'green'); ?>
        </div>
        <div class="nav-section-label">TU ESPACIO</div>
        <nav>
          <?php foreach ($enlaces as [$ruta, $simbolo, $texto]): ?>
          <a class="side-link <?php echo $actual === $ruta
              ? 'active'
              : ''; ?>" href="<?php echo escapar(
    url($plan . ($ruta ? '/' . $ruta : '')),
); ?>" <?php echo $actual === $ruta ? ' aria-current="page"' : ''; ?>>
            <?php echo icono($simbolo, 19); ?>
            <span><?php echo escapar($texto); ?></span>
            <?php if ($ruta === 'sesiones'): ?>
            <small><?php echo count($activas); ?></small>
            <?php endif; ?>
          </a>
          <?php endforeach; ?> <?php if ($pro): ?>
          <div class="nav-section-label section-gap">TU CAFETERÍA</div>
          <?php foreach ($cafeteria as [$ruta, $simbolo, $texto]): ?>
          <a class="side-link <?php echo $actual === $ruta
              ? 'active'
              : ''; ?>" href="<?php echo escapar(
    url($plan . '/' . $ruta),
); ?>" <?php echo $actual === $ruta ? ' aria-current="page"' : ''; ?>>
            <?php echo icono($simbolo, 19); ?>
            <span><?php echo escapar($texto); ?></span>
          </a>
          <?php endforeach; ?> <?php endif; ?> <?php if ($usuario['rol'] === 'responsable'): ?>
          <div class="nav-section-label section-gap">CONFIGURACIÓN</div>
          <a class="side-link <?php echo $actual === 'administracion'
              ? 'active'
              : ''; ?>" href="<?php echo escapar(url($plan . '/administracion')); ?>">
            <?php echo icono('ajustes', 19); ?>
            <span>Administración</span>
          </a>
          <?php endif; ?>
        </nav>
        <div class="sidebar-bottom">
          <div class="sidebar-tip">
            <img src="<?php echo escapar(url('assets/images/jirafa.svg')); ?>" alt="" />
            <div>
              Todo en su sitio.
              <small>Tú disfruta del momento.</small>
            </div>
          </div>
          <a class="back-plans" href="<?php echo escapar(
              url($plan . '/familia'),
          ); ?>"><?php echo icono('familias', 16); ?>Acceso para familias</a>
          <a class="back-plans" href="<?php echo escapar(url()); ?>">← Volver a los planes</a>
        </div>
      </aside>
      <div class="workspace-main">
        <header class="topbar">
          <div class="topbar-brand"><?= componente('logotipo', ['pequeno' => true]) ?></div>
          <div class="topbar-left">
            <button
              class="icon-btn hamburger"
              type="button"
              data-abrir-menu
              aria-label="Abrir menú"
              aria-controls="menu-lateral"
              aria-expanded="false"
            >
              <?php echo icono('menu', 22); ?>
            </button>
            <span class="breadcrumb">
              Mi espacio
              <span>/</span>
              <strong><?php echo escapar($titulo); ?></strong>
            </span>
          </div>
          <div class="topbar-right">
            <span class="demo-tag">
              <span></span>
              Demo · datos ficticios
            </span>
            <a class="notification" href="<?php echo escapar(
                url($plan . '/sesiones?estado=avisos'),
            ); ?>" aria-label="<?php echo $avisos + $solicitudesPendientes; ?> avisos de sesiones">
              <?php
              echo icono('reloj', 20);
              if ($avisos + $solicitudesPendientes > 0): ?>
              <i><?php echo $avisos + $solicitudesPendientes; ?></i>
              <?php endif;
              ?>
            </a>
            <details class="profile-wrap">
              <summary class="profile">
                <span class="avatar"><?php echo escapar(
                    mb_substr($usuario['nombre'], 0, 1),
                ); ?></span>
                <span>
                  <?php echo escapar($usuario['nombre']); ?>
                  <small><?php echo $usuario['rol'] === 'responsable'
                      ? 'Responsable'
                      : 'Empleado'; ?></small>
                </span>
                <span>⌄</span>
              </summary>
              <div class="profile-menu">
                <p>PROBAR OTRO ROL</p>
                <?php foreach (
                    ['responsable' => 'Responsable', 'empleado' => 'Empleado']
                    as $rol => $texto
                ):
                    echo formularioAccion($plan . '/personal/rol', ['rol' => $rol], $texto, '');
                endforeach; ?>
                <small>Acceso rápido exclusivo de la demo.</small>
              </div>
            </details>
          </div>
        </header>
        <main class="content" id="contenido">
          <section class="live-notifications" aria-label="Solicitudes y pedidos" aria-live="polite">
            <button class="btn btn-outline" type="button" data-activar-sonido>Activar sonido de avisos</button>
            <span data-estado-conexion>Conectando avisos…</span>
            <div data-lista-avisos></div>
          </section>
          <?php if ($aviso): ?>
          <div class="<?php echo $aviso['correcto']
              ? 'family-notice'
              : 'inline-error'; ?>" role="<?php echo $aviso['correcto']
    ? 'status'
    : 'alert'; ?>"><?php echo escapar($aviso['mensaje']); ?></div>
          <?php endif; ?> <?php echo $contenido; ?>
        </main>
        <footer class="workspace-footer">
          <span>Playlandia Café · Cada pequeño momento cuenta.</span>
          <span>
            <span class="status-dot"></span>
            Demo conectada · <?php echo $pro ? 'Profesional' : 'Básico'; ?>
          </span>
        </footer>
      </div>
    </div>
    <div id="aviso-operacion" class="toast" role="alert" hidden></div>
  </body>
</html>
