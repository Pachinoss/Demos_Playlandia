<div class="page-heading">
  <div>
    <p class="eyebrow">VUESTROS PEQUEÑOS, SIEMPRE CERCA</p>
    <h1>Hola, <?php echo escapar($familia['responsable']); ?>.</h1>
    <p>Consulta cuándo ha entrado tu hijo, su salida prevista y sus visitas anteriores.</p>
  </div>
  <a class="btn btn-outline" href="<?php echo escapar(url($plan . '/familia')); ?>"><?php echo icono('reloj', 16); ?>Actualizar</a>
</div>
<?php if ($plan === 'profesional' && !empty($_SESSION['mesa_qr'][$plan])): ?>
<p class="family-notice"><a href="<?= escapar(url($plan . '/carta')) ?>">Ver la carta y pedir desde mi mesa →</a></p>
<?php endif; ?>
<div data-actualizar="<?php echo escapar(url($plan . '/familia?fragmento=1')); ?>" data-intervalo="10000"><?php require __DIR__ . '/cuenta-contenido.php'; ?></div>
<p class="family-privacy">
  <?php echo icono('escudo', 17); ?>Solo puedes consultar los datos de tu propia familia. Los horarios se actualizan
  automáticamente cada 10 segundos.
</p>
