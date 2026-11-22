<?php if ($pestana === 'servidos'): ?>
<div class="served-grid"><?php
$servidos = array_reverse(
  array_filter($estado['pedidos'], fn(array $pedido): bool => $pedido['estado'] === 'servido'),
);
foreach ($servidos as $pedido):
  echo componente('pedido', compact('pedido', 'estado', 'plan'));
endforeach;
if (!$servidos):
  echo vacio('Aún no hay pedidos servidos');
endif;
?></div>
<?php else: ?>
<div class="kanban">
  <?php foreach (
    ['pendiente' => 'Pendiente', 'preparando' => 'Preparando', 'listo' => 'Listo para servir']
    as $paso => $texto
):
    $lista = array_filter(
        $estado['pedidos'],
        fn(array $pedido): bool => $pedido['estado'] === $paso,
    ); ?>
  <section class="kanban-column">
    <h2>
      <span class="status-dot <?php echo $paso === 'pendiente' ? 'orange-dot' : ''; ?>"></span>
      <?php echo $texto; ?>
      <span class="count-bubble"><?php echo count($lista); ?></span>
    </h2>
    <?php foreach ($lista as $pedido): echo componente('pedido', compact('pedido', 'estado', 'plan')); endforeach; if (!$lista): ?>
    <div class="kanban-empty">
      <?php echo icono('cafe', 25); ?>
      <p>
        Todo a su tiempo.
        <br />
        No hay pedidos aquí.
      </p>
    </div>
    <?php endif; ?>
  </section>
  <?php endforeach; ?>
</div>
<?php endif; ?>
