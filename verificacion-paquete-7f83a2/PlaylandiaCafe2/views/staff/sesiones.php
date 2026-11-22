<?php echo componente('encabezado', [
    'antetitulo' => 'PARQUE / CONTROL DE TIEMPOS',
    'encabezado' => 'Sesiones de juego',
    'descripcion' => 'Pases activos, próximas salidas y solicitudes de ampliación.',
    'boton' => 'Registrar entrada',
    'enlace' => url($plan . '/sesiones?entrada=1'),
]); ?>
<form class="toolbar standalone" method="get" action="<?php echo escapar(
    url($plan . '/sesiones'),
); ?>">
  <div class="tabs">
    <a class="<?php echo $filtro === 'todas' ? 'selected' : ''; ?>" href="<?php echo escapar(
    url($plan . '/sesiones'),
); ?>">En juego</a>
    <a class="<?php echo $filtro === 'avisos' ? 'selected' : ''; ?>" href="<?php echo escapar(
    url($plan . '/sesiones?estado=avisos'),
); ?>">Con aviso</a>
  </div>
  <label class="search">
    <?php echo icono('buscar', 17); ?>
    <input
      name="buscar"
      aria-label="Buscar niño o familia"
      placeholder="Buscar niño o familia…"
      value="<?php echo escapar($busqueda); ?>"
    />
  </label>
  <button class="small-btn" type="submit">Buscar</button>
  <?php if ($filtro === 'avisos'): ?>
  <input type="hidden" name="estado" value="avisos" />
  <?php endif; ?>
</form>
<div data-actualizar="<?php echo escapar(
    url(
        $plan .
            '/sesiones?' .
            http_build_query(['fragmento' => 1, 'buscar' => $busqueda, 'estado' => $filtro]),
    ),
); ?>" data-intervalo="15000"><?php require __DIR__ . '/sesiones-lista.php'; ?></div>
<p class="help-text">
  <?php echo icono(
      'reloj',
      15,
  ); ?>Aviso a 5 minutos del final. Ampliación en bloques de 15 minutos. El aforo máximo es de 25
  niños.
</p>
<?php if (isset($_GET['entrada'])): ?>
<?php echo componente('modal-inicio', [
    'tituloModal' => '¡Una nueva aventura!',
    'descripcionModal' => 'Selecciona al pequeño y su tiempo de juego.',
    'cerrar' => url($plan . '/sesiones'),
]); ?>
  <form method="post" action="<?php echo escapar(
      url($plan . '/sesiones/entrada'),
  ); ?>" data-formulario-asincrono data-formulario-entrada>
    <?php echo campoCsrf(); ?>
    <div class="field">
      <label for="familia-entrada">Familia</label>
      <select id="familia-entrada" name="familia_id" required data-familia-entrada>
        <?php foreach ($estado['familias'] as $familia): ?>
        <option value="<?php echo escapar($familia['id']); ?>"><?php echo escapar(
    $familia['nombre'] . ' · ' . $familia['responsable'],
); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="nino-entrada">Niño/a</label>
      <select id="nino-entrada" name="nino_id" required data-nino-entrada>
        <option value="">Selecciona un niño disponible</option>
        <?php foreach ($estado['familias'] as $familia): ?>
        <optgroup label="<?php echo escapar($familia['nombre']); ?>">
          <?php foreach ($familia['ninos'] as $nino): ?>
          <option value="<?php echo escapar($nino['id']); ?>" data-familia="<?php echo escapar(
    $familia['id'],
); ?>" <?php echo in_array(
    $nino['id'],
    array_column(Playlandia\Models\Estado::sesionesActivas($estado), 'nino_id'),
    true,
)
    ? ' disabled data-ocupado'
    : ''; ?>><?php echo escapar($nino['nombre']); ?></option>
          <?php endforeach; ?>
        </optgroup>
        <?php endforeach; ?>
      </select>
    </div>
    <?php echo campo(
        'Tiempo de juego',
        'minutos',
        '60',
        ['required' => true],
        [30 => '30 minutos', 60 => '60 minutos', 90 => '90 minutos', 120 => '120 minutos'],
    ); ?>
    <div class="form-note">
      <?php echo icono(
          'escudo',
      ); ?>Aforo máximo de 25 niños. Un adulto responsable debe permanecer en el establecimiento.
    </div>
    <div class="modal-actions">
      <a class="btn btn-outline" href="<?php echo escapar(
          url($plan . '/sesiones'),
      ); ?>">Cancelar</a>
      <button class="btn" type="submit">Registrar entrada <?php echo icono(
          'flecha',
          17,
      ); ?></button>
    </div>
  </form>
</dialog>
<?php endif; ?>
