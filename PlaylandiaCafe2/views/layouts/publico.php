<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#1c3044" />
    <meta name="description" content="Playlandia Café: café, juego y tiempo en familia. Explora las demos y el espacio familiar." />
    <title><?php echo escapar($titulo); ?> · Playlandia Café</title>
    <link rel="icon" href="<?php echo escapar(
        url('assets/images/jirafa.svg'),
    ); ?>" type="image/svg+xml" />
    <link rel="stylesheet" href="<?php echo escapar(url('assets/css/aplicacion.css')); ?>" />
    <link rel="stylesheet" href="<?php echo escapar(
        url('assets/css/estudio.css') .
            '?v=' .
            filemtime(RAIZ_APLICACION . '/assets/css/estudio.css'),
    ); ?>" />
    <script type="module" src="<?php echo escapar(url('assets/js/aplicacion.js')); ?>"></script>
  </head>
  <body>
    <?php echo $contenido; ?>
    <div id="aviso-operacion" class="toast" role="alert" hidden></div>
  </body>
</html>
