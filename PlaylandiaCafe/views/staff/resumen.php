<?php use Playlandia\Models\Estado; ?>
<div class="page-heading">
  <div>
    <p class="eyebrow">UN NUEVO DÍA PARA DISFRUTAR</p>
    <h1>Hola, <?php echo escapar($usuario['nombre']); ?>. Que empiece lo bueno ☀</h1>
    <p><?php echo escapar(date('d/m/Y')); ?></p>
  </div>
  <div class="heading-actions">
    <a class="btn btn-outline" href="<?php echo escapar(url($plan . '/familias?nueva=1')); ?>"><?php echo icono('familias', 17); ?>Nueva familia</a>
    <a class="btn" href="<?php echo escapar(url($plan . '/sesiones?entrada=1')); ?>"><?php echo icono('mas', 18); ?>Registrar entrada</a>
  </div>
</div>
<section class="dashboard-welcome">
  <div>
    <span class="pill">AQUÍ, CADA MOMENTO CUENTA</span>
    <h2>
      Pequeñas aventuras.
      <br />
      <em>Todo bajo control.</em>
    </h2>
    <p>
      Tu espacio, de un vistazo. Para que puedas centrarte
      <br class="desktop-break" />
      en lo que mejor sabes hacer: cuidar de las familias.
    </p>
    <a href="<?php echo escapar(url($plan . '/sesiones')); ?>">Ver las sesiones de hoy <?php echo icono('flecha', 16); ?></a>
  </div>
  <div class="welcome-art">
    <span class="welcome-star">✳</span>
    <img src="<?php echo escapar(url('assets/images/jirafa.svg')); ?>" alt="La jirafa de Playlandia" />
    <span class="welcome-orbit"></span>
    <span class="welcome-speech">¡A jugar!</span>
  </div>
</section>
<div class="stats-grid <?php echo $plan === 'profesional' ? 'four' : 'three'; ?>"><?php echo componente('estadistica', [
  'etiqueta' => 'Niños jugando',
  'valor' => $resumen['jugando'],
  'secundario' => ' / 25',
  'detalle' => $resumen['libres'] . ' plazas disponibles',
  'simbolo' => 'familias',
  'ocupacion' => $resumen['jugando'] * 4,
]); ?> <?php echo componente('estadistica', [
      'etiqueta' => 'Familias en el espacio',
      'valor' => $resumen['familias'],
      'detalle' => count($estado['familias']) . ' familias registradas',
      'simbolo' => 'sol',
      'tono' => 'yellow',
    ]); ?> <?php echo componente('estadistica', [
      'etiqueta' => 'Atención al tiempo',
      'valor' => $resumen['avisos'],
      'detalle' => 'Sesiones por terminar o excedidas',
      'simbolo' => 'reloj',
      'tono' => 'orange',
    ]); ?> <?php if ($plan === 'profesional'):
      echo componente('estadistica', [
        'etiqueta' => 'Mesas ocupadas',
        'valor' => $resumen['ocupadas'],
        'secundario' => ' / 10',
        'detalle' => 'El juego y el café, conectados',
        'simbolo' => 'mesas',
      ]);
    endif; ?></div>
<div class="dashboard-columns">
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>
          Ahora en Playlandia
          <span class="count-bubble"><?php echo $resumen['jugando']; ?></span>
        </h2>
        <p>Pequeños exploradores, grandes aventuras.</p>
      </div>
      <a class="text-link" href="<?php echo escapar(url($plan . '/sesiones')); ?>">Ver todas <?php echo icono('flecha', 15); ?></a>
    </div>
    <?php echo componente('tabla-sesiones', [
      'sesiones' => array_slice($sesiones, 0, 5),
      'plan' => $plan,
      'compacta' => true,
    ]); ?>
    <a class="panel-bottom-link" href="<?php echo escapar(url($plan . '/sesiones?entrada=1')); ?>">
      <?php echo icono('mas', 16); ?>Dar la bienvenida a un pequeño explorador <?php echo icono('flecha', 16); ?>
    </a>
  </section>
  <section class="panel activity-panel">
    <div class="panel-header">
      <div>
        <h2>El día, en pequeños momentos</h2>
        <p>Lo último que ha pasado por aquí.</p>
      </div>
    </div>
    <div class="activity-list">
      <?php foreach ( array_slice($estado['actividad'], 0, 5) as $indice => $actividad ): ?>
      <div class="activity-item">
        <span class="activity-dot dot-<?php echo $indice % 3; ?>"><?php echo icono('bien', 13); ?></span>
        <div>
          <p><?php echo escapar($actividad['texto']); ?></p>
          <small><?php echo hora($actividad['momento']); ?> · <?php echo fecha($actividad['momento']); ?></small>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="activity-note"><?php echo icono('sol'); ?>Todo preparado para un gran día.</div>
  </section>
</div>
<?php if ( $resumen['avisos'] > 0 ): ?>
<div class="attention-banner">
  <span class="attention-icon"><?php echo icono('reloj', 22); ?></span>
  <div>
    <strong>Un pequeño recordatorio</strong>
    <p><?php echo $resumen['avisos']; ?> sesiones necesitan tu atención. Revisa los tiempos para que todo siga fluyendo.</p>
  </div>
  <a href="<?php echo escapar(url($plan . '/sesiones?estado=avisos')); ?>">Revisar sesiones <?php echo icono('flecha', 16); ?></a>
</div>
<?php endif; ?> <?php if ( $plan === 'profesional' ): ?>
<div class="pro-overview">
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>Un café, una conversación</h2>
        <p>Así está tu cafetería ahora.</p>
      </div>
      <a class="text-link" href="<?php echo escapar(url($plan . '/mesas')); ?>">Ver mesas <?php echo icono('flecha', 15); ?></a>
    </div>
    <div class="mini-tables">
      <?php foreach ( $estado['mesas'] as $mesa ): ?>
      <a href="<?php echo escapar(url($plan . '/mesas')); ?>" class="<?php echo $mesa['familia_id'] ? 'occupied' : ''; ?>">
        <?php echo icono('mesas', 23); ?>
        <strong><?php echo str_pad((string) $mesa['numero'], 2, '0', STR_PAD_LEFT); ?></strong>
        <small><?php echo $mesa['familia_id'] ? 'Ocupada' : 'Libre'; ?></small>
      </a>
      <?php endforeach; ?>
    </div>
  </section>
</div>
<?php endif; ?>
<p class="dashboard-note">
  <?php echo icono('escudo', 15); ?>Estás en una demo con información ficticia. Cada plan mantiene su propio estado.
</p>
