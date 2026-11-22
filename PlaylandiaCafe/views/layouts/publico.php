<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#f7f5ef" />
    <title><?php echo escapar($titulo); ?> · Playlandia Café</title>
    <link rel="icon" href="<?php echo escapar(url('assets/images/jirafa.svg')); ?>" type="image/svg+xml" />
    <link rel="stylesheet" href="<?php echo escapar(url('assets/css/aplicacion.css')); ?>" />
    <script type="module" src="<?php echo escapar(url('assets/js/aplicacion.js')); ?>"></script>
  </head>
  <body>
    <?php echo $contenido; ?>
    <div id="aviso-operacion" class="toast" role="alert" hidden></div>
  </body>
</html>
