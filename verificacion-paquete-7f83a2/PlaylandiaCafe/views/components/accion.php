<form method="post" action="<?php echo escapar(url($accion)); ?>" data-formulario-asincrono class="formulario-en-linea">
  <?php echo campoCsrf(); ?> <?php foreach ($campos as $nombre => $valor): ?>
  <input type="hidden" name="<?php echo escapar($nombre); ?>" value="<?php echo escapar($valor); ?>" />
  <?php endforeach; ?>
  <button class="<?php echo escapar($clase); ?>" type="submit"><?php echo $simbolo ? icono($simbolo, 14) : '';
  echo escapar($texto); ?></button>
</form>
