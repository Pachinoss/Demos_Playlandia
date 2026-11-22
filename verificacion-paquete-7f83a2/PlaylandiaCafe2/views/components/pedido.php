<?php $etiquetas = ['pendiente' => 'Preparar', 'preparando' => 'Marcar listo', 'listo' => 'Servido']; ?>
<article class="order-card">
  <div class="order-card-top">
    <div>
      <strong>Mesa <?php echo Playlandia\Models\Registros::buscar($estado['mesas'], $pedido['mesa_id'])['numero']; ?></strong>
      <small><?php echo escapar(Playlandia\Models\Estado::familia($estado, $pedido['familia_id'])); ?></small>
    </div>
    <span class="order-time"><?php echo icono('reloj', 12);
    echo hora($pedido['creado_en']); ?></span>
  </div>
  <ul>
    <?php foreach ( $pedido['lineas'] as $linea ): ?>
    <li>
      <span class="quantity"><?php echo $linea['cantidad']; ?>×</span>
      <span><?php echo escapar($linea['nombre']); ?></span>
      <strong><?php echo euros($linea['cantidad'] * $linea['precio']); ?></strong>
    </li>
    <?php endforeach; ?>
  </ul>
  <?php if ( $pedido['nota'] !== '' ): ?>
  <p class="order-note"><?php echo escapar($pedido['nota']); ?></p>
  <?php endif; ?>
  <div class="order-total">
    <span>Total</span>
    <strong><?php echo euros(
      array_sum(array_map(fn(array $linea): int => $linea['cantidad'] * $linea['precio'], $pedido['lineas'])),
    ); ?></strong>
  </div>
  <?php if ($pedido['estado'] !== 'servido'):
    echo formularioAccion(
      $plan . '/pedidos/avanzar',
      ['id' => $pedido['id']],
      $etiquetas[$pedido['estado']] ?? 'Revisar',
      'btn full ' . ($pedido['estado'] === 'listo' ? '' : 'btn-outline'),
      'flecha',
    );
  else:
    echo insignia('Servido · ' . fecha($pedido['creado_en']), 'gray');
  endif; ?>
</article>
