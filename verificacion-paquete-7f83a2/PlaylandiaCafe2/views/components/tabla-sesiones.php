<div class="session-grid <?= !empty($compacta) ? 'session-compact' : '' ?>">
<?php foreach ($sesiones as $sesion): ?>
  <article class="session-ticket" data-sesion="<?= escapar($sesion['id']) ?>">
    <div class="session-person"><span class="child-avatar avatar-<?= ord(
        $sesion['nino_nombre'][0],
    ) % 4 ?>"><?= escapar(mb_substr($sesion['nino_nombre'], 0, 1)) ?></span><div><h3><?= escapar(
    $sesion['nino_nombre'],
) ?></h3><p><?= escapar($sesion['familia_nombre']) ?></p><?php foreach ($familias ?? [] as $ficha):
    if ($ficha['id'] === $sesion['familia_id']): ?><small><?= escapar(
    $ficha['responsable'],
) ?> · Responsable</small><?php break;endif;
endforeach; ?></div><span class="badge badge-<?= escapar(
    $sesion['tono'],
) ?>" data-estado-tiempo data-fin="<?= escapar($sesion['prevista']) ?>"><span></span><?= escapar(
    $sesion['etiqueta'],
) ?></span></div>
    <div class="session-clock"><span class="session-clock-label">TIEMPO RESTANTE</span><span class="timer timer-<?= escapar(
        $sesion['tono'],
    ) ?>" data-fin="<?= escapar($sesion['prevista']) ?>" data-cronometro><?= icono(
    'reloj',
    20,
) ?><span data-valor-tiempo><?= escapar(cronometro($sesion['restante'])) ?></span></span></div>
    <div class="session-schedule"><span>Entrada <strong><?= hora(
        $sesion['entrada'],
    ) ?></strong></span><span class="session-schedule-line" aria-hidden="true"></span><span>Salida prevista <strong><?= hora(
    $sesion['prevista'],
) ?></strong></span></div>
    <?php if (empty($compacta)): ?><div class="session-ticket-actions"><?php
echo formularioAccion(
    $plan . '/sesiones/ampliar',
    ['id' => $sesion['id']],
    '15 min',
    'small-btn',
    'mas',
);
echo formularioAccion(
    $plan . '/sesiones/salida',
    ['id' => $sesion['id']],
    'Salida',
    'small-btn small-btn-orange',
    'salir',
);
?></div><?php endif; ?>
  </article>
<?php endforeach; ?>
<?php if (!$sesiones):
    echo vacio('Sin sesiones que mostrar', 'Prueba otro filtro o registra una nueva entrada.');
endif; ?>
</div>
