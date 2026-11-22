<?php use Playlandia\Models\Estado;
$pro = $plan === 'profesional';
$proximas = $sesiones;
usort($proximas, fn(array $a, array $b): int => strcmp($a['prevista'], $b['prevista']));
$mesasVisibles = array_filter($estado['mesas'] ?? [], fn(array $m): bool => empty($m['retirada']));
$pendientes = count(
    array_filter($estado['solicitudes'] ?? [], fn(array $s): bool => $s['estado'] === 'pendiente'),
);
?>
<div class="page-heading"><div><p class="eyebrow">PANEL DE OPERACIONES / <?= escapar(
    date('d.m.Y'),
) ?></p><h1>Todo listo para un gran día.</h1><p>Hola, <?= escapar(
    $usuario['nombre'],
) ?>. Esto es lo que está pasando en Playlandia.</p></div><div class="heading-actions"><a class="btn btn-outline" href="<?= escapar(
    url($plan . '/familias?nueva=1'),
) ?>"><?= icono('familias') ?> Nueva familia</a><a class="btn" href="<?= escapar(
     url($plan . '/sesiones?entrada=1'),
 ) ?>"><?= icono('mas') ?> Registrar entrada</a></div></div>
<div class="stats-grid <?= $pro ? 'four' : 'three' ?>">
<?= componente('estadistica', [
    'etiqueta' => 'Niños jugando',
    'valor' => $resumen['jugando'],
    'secundario' => ' / 25',
    'detalle' => $resumen['libres'] . ' plazas disponibles',
    'simbolo' => 'familias',
    'ocupacion' => $resumen['jugando'] * 4,
]) ?>
<?= componente('estadistica', [
    'etiqueta' => 'Familias presentes',
    'valor' => $resumen['familias'],
    'detalle' => count($estado['familias']) . ' familias registradas',
    'simbolo' => 'familias',
    'tono' => 'yellow',
]) ?>
<?= componente('estadistica', [
    'etiqueta' => 'Sesiones con aviso',
    'valor' => $resumen['avisos'],
    'detalle' => 'Próximas salidas o tiempo excedido',
    'simbolo' => 'reloj',
    'tono' => 'orange',
]) ?>
<?php if ($pro):
    echo componente('estadistica', [
        'etiqueta' => 'Mesas ocupadas',
        'valor' => $resumen['ocupadas'],
        'secundario' => ' / ' . count($mesasVisibles),
        'detalle' => 'Parque y cafetería conectados',
        'simbolo' => 'mesas',
    ]);
endif; ?>
</div>
<div class="operations-strip"><div><span class="operations-dot"></span><strong>Pequeñas aventuras, en marcha.</strong><span><?= $pendientes ?> solicitudes de ampliación pendientes</span></div><a href="<?= escapar(
     url($plan . '/sesiones'),
 ) ?>">Ver sesiones <?= icono('flecha', 16) ?></a></div>
<div class="operations-grid"><section class="panel operations-sessions"><div class="panel-header"><div><p class="section-index">01 / TIEMPO DE JUEGO</p><h2>Las próximas salidas</h2></div><a class="text-link" href="<?= escapar(
    url($plan . '/sesiones'),
) ?>">Ver todas <?= icono('flecha', 16) ?></a></div><?= componente('tabla-sesiones', [
    'sesiones' => array_slice($proximas, 0, 4),
    'familias' => $estado['familias'],
    'plan' => $plan,
    'compacta' => true,
]) ?></section>
<aside class="operations-aside"><section class="operations-actions"><p class="section-index">02 / A MANO</p><h2>Lo que necesitas.<br />A un solo paso.</h2><a href="<?= escapar(
    url($plan . '/sesiones?entrada=1'),
) ?>"><?= icono(
    'mas',
) ?><span>Registrar entrada<small>Dar la bienvenida al juego</small></span><?= icono(
    'flecha',
) ?></a><?php if ($pro): ?><a href="<?= escapar(url($plan . '/pedidos')) ?>"><?= icono(
    'pedidos',
) ?><span>Pedidos<small>Preparación y servicio</small></span><?= icono(
    'flecha',
) ?></a><a href="<?= escapar(url($plan . '/cuentas')) ?>"><?= icono(
    'cuentas',
) ?><span>Cuentas<small>Juego y consumiciones</small></span><?= icono(
    'flecha',
) ?></a><?php else: ?><a href="<?= escapar(url($plan . '/reservas')) ?>"><?= icono(
    'reloj',
) ?><span>Reservas<small>Organizar los próximos encuentros</small></span><?= icono(
    'flecha',
) ?></a><?php endif; ?></section>
<section class="operations-brand"><img src="<?= escapar(
    url('assets/images/juego.svg'),
) ?>" alt="" /><div><strong>Un espacio para crecer.</strong><p>Jugar. Compartir. Disfrutar.</p></div></section></aside></div>
<?php if (
    $resumen['avisos'] > 0
): ?><div class="attention-banner"><span class="attention-icon"><?= icono(
    'reloj',
    22,
) ?></span><div><strong><?= $resumen[
    'avisos'
] ?> sesiones necesitan atención</strong><p>Revisa las próximas salidas y los tiempos excedidos.</p></div><a href="<?= escapar(
     url($plan . '/sesiones?estado=avisos'),
 ) ?>">Revisar sesiones <?= icono('flecha', 16) ?></a></div><?php endif; ?>
<div class="operations-bottom"><section class="panel"><div class="panel-header"><div><p class="section-index">03 / ACTIVIDAD</p><h2>Lo último en el local</h2></div></div><div class="activity-list"><?php foreach (
    array_slice($estado['actividad'], 0, 4)
    as $actividad
): ?><div class="activity-item"><span class="activity-dot"><?= icono(
    'bien',
    14,
) ?></span><div><p><?= escapar($actividad['texto']) ?></p><small><?= hora(
    $actividad['momento'],
) ?> · <?= fecha($actividad['momento']) ?></small></div></div><?php endforeach; ?></div></section>
<?php if (
    $pro
): ?><section class="panel"><div class="panel-header"><div><p class="section-index">04 / CAFETERÍA</p><h2>El mapa de las mesas</h2></div><a class="text-link" href="<?= escapar(
    url($plan . '/mesas'),
) ?>">Gestionar <?= icono('flecha', 16) ?></a></div><div class="mini-tables"><?php foreach (
    $mesasVisibles
    as $mesa
): ?><a href="<?= escapar(url($plan . '/mesas')) ?>" class="<?= $mesa['familia_id']
    ? 'occupied'
    : '' ?>"><strong><?= str_pad(
    (string) $mesa['numero'],
    2,
    '0',
    STR_PAD_LEFT,
) ?></strong><small><?= $mesa['familia_id']
    ? 'Ocupada'
    : 'Libre' ?></small></a><?php endforeach; ?></div></section><?php endif; ?></div>
<p class="dashboard-note"><?= icono(
    'escudo',
    15,
) ?> Demo con información ficticia. Cada plan mantiene su propio estado.</p>
