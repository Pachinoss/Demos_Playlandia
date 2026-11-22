<?= componente('encabezado', [
    'antetitulo' => 'CELEBRAMOS JUNTOS',
    'encabezado' => 'Reservas del local',
    'descripcion' => 'Gestiona las solicitudes y confirma los detalles con cada familia.',
    'boton' => 'Nueva reserva',
    'enlace' => url($plan . '/reserva'),
]) ?>
<section class="panel service-form">
<?php
$reservas = array_reverse($estado['reservas'] ?? []);
if (!$reservas) {
    echo vacio('Todavía no hay reservas');
}
?>
<?php foreach ($reservas as $r): ?>
  <article class="reservation-row">
    <div><h2><?= escapar($r['nombre']) ?></h2><p><?= fecha($r['inicio']) ?> · <?= hora(
     $r['inicio'],
 ) ?>–<?= hora($r['fin']) ?> · <?= (int) $r['personas'] ?> asistentes</p><p><?= escapar(
     $r['telefono'],
 ) ?> · <?= escapar($r['nota']) ?></p></div>
    <?= insignia(ucfirst($r['estado']), $r['estado'] === 'confirmada' ? 'green' : 'orange') ?>
    <?php if ($r['estado'] === 'pendiente') {
        echo formularioAccion(
            $plan . '/reservas/resolver',
            ['id' => $r['id'], 'estado' => 'confirmada'],
            'Confirmar',
            'btn',
        );
    } ?>
    <?php if ($r['estado'] !== 'cancelada') {
        echo formularioAccion(
            $plan . '/reservas/resolver',
            ['id' => $r['id'], 'estado' => 'cancelada'],
            'Cancelar reserva',
            'btn btn-outline',
        );
    } ?>
  </article>
<?php endforeach; ?>
</section>
