<div class="stats-grid three"><?php echo componente('estadistica', [
    'etiqueta' => 'Jugando ahora',
    'valor' => $resumen['jugando'] . ' / 25',
    'detalle' => 'Aforo de la zona infantil',
    'simbolo' => 'familias',
]); ?> <?php echo componente('estadistica', [
     'etiqueta' => 'Plazas disponibles',
     'valor' => $resumen['libres'],
     'detalle' => $resumen['libres'] ? 'Hay sitio para nuevas aventuras' : 'Aforo completo',
     'simbolo' => 'sol',
     'tono' => 'yellow',
 ]); ?> <?php echo componente('estadistica', [
     'etiqueta' => 'Sesiones con aviso',
     'valor' => $resumen['avisos'],
     'detalle' => 'Últimos 5 minutos o tiempo excedido',
     'simbolo' => 'reloj',
     'tono' => 'orange',
 ]); ?></div>
<?php if ($solicitudes): ?>
<section class="panel family-requests-panel">
  <div class="panel-header">
    <div>
      <h2>Las familias piden un poquito más de juego</h2>
      <p>Revisa estas solicitudes antes de modificar la salida prevista.</p>
    </div>
  </div>
  <?php foreach ($solicitudes as $solicitud): ?>
  <div class="family-staff-request">
    <div>
      <strong><?php echo escapar($solicitud['nino_nombre']); ?> · +15 minutos</strong>
      <small><?php echo escapar(
          Playlandia\Models\Estado::familia($estado, $solicitud['familia_id']),
      ); ?> · <?php echo hora($solicitud['creado_en']); ?></small>
    </div>
    <?php
    echo formularioAccion(
        $plan . '/sesiones/solicitudes',
        ['id' => $solicitud['id'], 'decision' => 'rechazada'],
        'Rechazar',
        'btn btn-outline',
    );
    echo formularioAccion(
        $plan . '/sesiones/solicitudes',
        ['id' => $solicitud['id'], 'decision' => 'aprobada'],
        'Aprobar +15 min',
        'btn',
    );
    ?>
  </div>
  <?php endforeach; ?>
</section>
<?php endif; ?>
<section class="panel"><?php echo componente('tabla-sesiones', [
    'sesiones' => $sesiones,
    'plan' => $plan,
    'familias' => $estado['familias'],
]); ?></section>
