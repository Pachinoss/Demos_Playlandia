<div class="boot">
  <?php echo componente('logotipo'); ?>
  <div class="boot-error">
    <p class="eyebrow"><?php echo (int) $codigo; ?></p>
    <h1><?php echo escapar($titulo); ?></h1>
    <p><?php echo escapar($mensaje); ?></p>
    <a class="btn" href="<?php echo escapar(url()); ?>">Volver al inicio <?php echo icono('flecha', 17); ?></a>
  </div>
</div>
