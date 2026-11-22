<?php $aviso = Playlandia\Core\Sesion::consumirAviso(); ?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#1c3044" />
    <title>Espacio de familias · Playlandia Café</title>
    <link rel="icon" href="<?php echo escapar(url('assets/images/jirafa.svg')); ?>" />
    <link rel="stylesheet" href="<?php echo escapar(url('assets/css/aplicacion.css')); ?>" />
    <?php require __DIR__ . '/recursos.php'; ?>
    <script type="module" src="<?php echo escapar(url('assets/js/aplicacion.js')); ?>"></script>
  </head>
  <body class="family-portal">
    <a class="skip-link" href="#contenido">Saltar al contenido</a>
    <header class="family-header wrap">
      <?php echo componente('logotipo', ['pequeno' => true]); ?>
      <span class="family-plan">Espacio de familias · Plan <?php echo $plan === 'profesional'
          ? 'Profesional'
          : 'Básico'; ?></span>
      <?php if (isset($familia)):
          echo formularioAccion(
              $plan . '/familia/salir',
              [],
              'Cerrar sesión',
              'btn btn-outline',
              'salir',
          );
      endif; ?>
    </header>
    <main class="family-main wrap" id="contenido">
      <nav class="portal-links" aria-label="Servicios para familias">
        <a class="btn btn-outline" href="<?= escapar(
            url($plan . '/reserva'),
        ) ?>">Reservar el local</a>
        <?php if ($plan === 'profesional'): ?>
          <button class="btn btn-outline" type="button" data-escanear-qr>Escanear QR de mi mesa</button>
          <?php if (
              !empty($_SESSION['mesa_qr'][$plan])
          ): ?><a class="btn btn-outline" href="<?= escapar(
    url($plan . '/carta'),
) ?>">Carta de mi mesa</a><?php endif; ?>
        <?php endif; ?>
      </nav>
      <?php
      if ($aviso): ?>
      <p class="<?php echo $aviso['correcto']
          ? 'family-notice'
          : 'inline-error'; ?>" role="<?php echo $aviso['correcto']
    ? 'status'
    : 'alert'; ?>"><?php echo escapar($aviso['mensaje']); ?></p>
      <?php endif;
      echo $contenido;
      ?>
    </main>
    <footer class="family-footer wrap">
      <a href="<?php echo escapar(url()); ?>">← Volver a la selección de planes</a>
      <a href="<?php echo escapar(url($plan)); ?>">Acceso del personal</a>
    </footer>
    <div id="aviso-operacion" class="toast" role="alert" hidden></div>
    <?php if ($plan === 'profesional'): ?>
    <dialog class="qr-scanner" data-dialogo-qr>
      <h2>Escanea el QR de tu mesa</h2>
      <p>Permite la cámara o elige una foto del código.</p>
      <div class="portal-links"><button class="btn" type="button" data-activar-camara>Activar cámara</button><label class="btn btn-outline" for="foto-qr">Elegir foto del QR</label><input id="foto-qr" type="file" accept="image/*" data-foto-qr class="qr-file" /></div>
      <div id="lector-qr"></div>
      <p data-error-qr role="status"></p>
      <button class="btn btn-outline" type="button" data-cerrar-qr>Cerrar escáner</button>
    </dialog>
    <?php endif; ?>
  </body>
</html>
