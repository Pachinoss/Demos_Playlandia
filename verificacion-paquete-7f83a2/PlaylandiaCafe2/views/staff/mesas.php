<?php use Playlandia\Models\{Estado, Registros};
$ocupadas = count(
    array_filter($estado['mesas'], fn(array $mesa): bool => (bool) $mesa['familia_id']),
);
?> <?php echo componente('encabezado', [
     'antetitulo' => 'CAFETERÍA / SALA Y CÓDIGOS QR',
     'encabezado' => 'Gestión de mesas',
     'descripcion' => 'Disponibilidad, ocupación y acceso a la carta de cada mesa.',
     'boton' => 'Ver pedidos',
     'enlace' => url($plan . '/pedidos'),
     'estilo' => 'btn-outline',
     'simbolo' => 'pedidos',
 ]); ?>
<div class="table-status-strip">
  <span>
    <i class="status-dot"></i>
    <strong><?php echo count($estado['mesas']) - $ocupadas; ?></strong>
    mesas libres
  </span>
  <span>
    <i class="status-dot orange-dot"></i>
    <strong><?php echo $ocupadas; ?></strong>
    ocupadas
  </span>
  <span><?php
  echo icono('mesas', 17);
  echo count($estado['mesas']);
  ?> mesas en total</span>
</div>
<?php if ($usuario['rol'] === 'responsable'): ?>
<section class="panel service-form">
  <h2>Mesas y códigos QR</h2><p>Añade o retira mesas y descarga su QR para colocarlo en el local.</p>
  <form method="post" action="<?= escapar(
      url($plan . '/mesas/crear'),
  ) ?>" data-formulario-asincrono>
    <?= campoCsrf() ?><div class="form-grid"><?php
echo campo('Número de mesa', 'numero', '', [
    'type' => 'number',
    'min' => 1,
    'max' => 999,
    'required' => true,
]);
echo campo('Plazas', 'plazas', '4', ['type' => 'number', 'min' => 1, 'max' => 30, 'required' => true]);
?></div>
    <button class="btn" type="submit">Añadir mesa y generar QR</button>
  </form>
  <label class="field qr-origin">Dirección pública de la página para los QR<input type="url" data-origen-qr placeholder="https://tu-dominio.es" /></label>
  <p class="help-text">Usa una dirección accesible desde los móviles del local. localhost solo funciona en este ordenador.</p>
</section>
<?php endif; ?>
<div class="toolbar standalone">
  <nav class="tabs" aria-label="Estado de las mesas">
    <?php foreach (
        ['todas' => 'Todas', 'libres' => 'Libres', 'ocupadas' => 'Ocupadas']
        as $valor => $texto
    ): ?>
    <a href="<?php echo escapar(
        url($plan . '/mesas?estado=' . $valor),
    ); ?>" class="<?php echo $filtro === $valor ? 'selected' : ''; ?>"><?php echo $texto; ?></a>
    <?php endforeach; ?>
  </nav>
  <span class="muted">Elige una mesa para empezar</span>
</div>
<div class="tables-grid">
  <?php foreach ($estado['mesas'] as $mesa):
      if (
          ($filtro === 'libres' && $mesa['familia_id']) ||
          ($filtro === 'ocupadas' && !$mesa['familia_id'])
      ) {
          continue;
      } ?>
  <article class="table-card <?php echo $mesa['familia_id'] ? 'table-occupied' : ''; ?>">
    <div class="table-card-header">
      <h2>Mesa <?php echo str_pad((string) $mesa['numero'], 2, '0', STR_PAD_LEFT); ?></h2>
      <?php echo insignia(
          $mesa['familia_id'] ? 'Ocupada' : 'Libre',
          $mesa['familia_id'] ? 'orange' : 'green',
      ); ?>
    </div>
    <div class="table-pass"><strong><?= str_pad(
        (string) $mesa['numero'],
        2,
        '0',
        STR_PAD_LEFT,
    ) ?></strong><span><?=
icono('mesas', 25) . (int) $mesa['plazas']
?> PLAZAS</span></div>
    <div class="table-info">
      <strong><?php echo $mesa['familia_id']
          ? escapar(Estado::familia($estado, $mesa['familia_id']))
          : 'Esperando una buena compañía'; ?></strong>
      <small><?php echo $mesa['plazas']; ?> plazas<?php if (
     $mesa['familia_id']
 ): ?> · <?php echo euros(
     Estado::saldo($estado, $mesa['familia_id']),
 ); ?> pendiente<?php endif; ?></small>
    </div>
    <?php if ($mesa['familia_id']): ?>
    <div class="table-buttons">
      <a class="btn btn-outline" href="<?php echo escapar(
          url($plan . '/pedidos?nuevo=1&mesa=' . rawurlencode($mesa['id'])),
      ); ?>"><?php echo icono('mas', 15); ?>Pedido</a>
      <a class="btn" href="<?php echo escapar(
          url($plan . '/cuentas?familia=' . rawurlencode($mesa['familia_id'])),
      ); ?>">Cuenta <?php echo icono('flecha', 15); ?></a>
      <?php echo formularioAccion(
          $plan . '/mesas/liberar',
          ['id' => $mesa['id']],
          'Liberar mesa',
          'release-table',
      ); ?>
    </div>
    <?php else: ?>
    <a class="btn btn-outline full" href="<?php echo escapar(
        url($plan . '/mesas?asignar=' . rawurlencode($mesa['id'])),
    ); ?>"><?php echo icono('mas', 16); ?>Asignar familia</a>
    <?php endif; ?>
    <?php if ($usuario['rol'] === 'responsable'): ?>
    <details class="table-qr"><summary>QR de la mesa <?= (int) $mesa['numero'] ?></summary>
      <canvas data-qr="<?= escapar(
          url($plan . '/carta?qr=' . rawurlencode($mesa['qr'])),
      ) ?>" data-mesa="<?= (int) $mesa['numero'] ?>" aria-label="QR de la mesa <?= (int) $mesa[
    'numero'
] ?>"></canvas>
      <a class="btn btn-outline" data-descargar-qr download="mesa-<?= (int) $mesa[
          'numero'
      ] ?>.png">Descargar QR</a>
      <a class="small-btn" href="<?= escapar(
          url($plan . '/carta?qr=' . rawurlencode($mesa['qr'])),
      ) ?>">Abrir carta de esta mesa</a>
      <?= formularioAccion(
          $plan . '/mesas/eliminar',
          ['id' => $mesa['id']],
          'Quitar mesa',
          'text-danger',
      ) ?>
    </details>
    <?php endif; ?>
  </article>
  <?php
  endforeach; ?>
</div>
<?php if (isset($_GET['asignar'])): ?> <?php
 $mesa = Registros::buscar($estado['mesas'], (string) $_GET['asignar']);
 $opciones = [];
 foreach ($estado['familias'] as $familia) {
     if (!in_array($familia['id'], array_column($estado['mesas'], 'familia_id'), true)) {
         $opciones[$familia['id']] = $familia['nombre'] . ' · ' . $familia['responsable'];
     }
 }
 ?>
<?php echo componente('modal-inicio', [
    'tituloModal' => 'Bienvenidos a la mesa ' . $mesa['numero'],
    'descripcionModal' => 'Vincula a la familia con sus consumiciones y su tiempo de juego.',
    'cerrar' => url($plan . '/mesas'),
]); ?>
  <form method="post" action="<?php echo escapar(
      url($plan . '/mesas/asignar'),
  ); ?>" data-formulario-asincrono>
    <?php echo campoCsrf(); ?>
    <input type="hidden" name="id" value="<?php echo escapar($mesa['id']); ?>" />
    <?php
    echo campo(
        'Familia',
        'familia_id',
        array_key_first($opciones) ?? '',
        ['required' => true],
        $opciones,
    );
    if (!$opciones): ?>
    <p>No hay familias sin mesa. Crea una ficha nueva en Familias.</p>
    <?php endif;
    ?>
    <div class="modal-actions">
      <a class="btn btn-outline" href="<?php echo escapar(url($plan . '/mesas')); ?>">Cancelar</a>
      <button class="btn" type="submit" <?php echo !$opciones
          ? ' disabled'
          : ''; ?>>Asignar mesa</button>
    </div>
  </form>
</dialog>
<?php endif; ?>
