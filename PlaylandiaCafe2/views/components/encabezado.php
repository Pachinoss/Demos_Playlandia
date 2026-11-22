<div class="page-heading">
  <div>
    <p class="eyebrow"><?php echo escapar($antetitulo); ?></p>
    <h1><?php echo escapar($encabezado); ?></h1>
    <p><?php echo escapar($descripcion); ?></p>
  </div>
  <?php if (isset($boton)): ?>
  <div class="heading-actions">
    <a class="btn <?php echo escapar($estilo ?? ''); ?>" href="<?php echo escapar($enlace); ?>"><?php echo icono($simbolo ?? 'mas', 17);
    echo escapar($boton); ?></a>
  </div>
  <?php endif; ?>
</div>
