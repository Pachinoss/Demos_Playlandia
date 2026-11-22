<?php
use Playlandia\Models\{Estado, Registros, ConsultasPanel};
$saldoTotal = array_sum(
    array_map(
        fn(array $familia): int => Estado::saldo($estado, $familia['id']),
        $estado['familias'],
    ),
);
$cobradoHoy = array_sum(
    array_column(
        array_filter(
            $estado['cobros'],
            fn(array $cobro): bool => fecha($cobro['creado_en']) === date('d/m/Y'),
        ),
        'importe',
    ),
);
$cuentasPendientes = count(
    array_filter(
        $estado['familias'],
        fn(array $familia): bool => Estado::saldo($estado, $familia['id']) > 0,
    ),
);
$consultas = new ConsultasPanel();
?> <?php echo componente('encabezado', [
     'antetitulo' => 'CAFETERÍA / CONTROL DE COBROS',
     'encabezado' => 'Cuentas y cobros',
     'descripcion' =>
         'Juego y consumiciones por familia, con cobros parciales y división de saldo.',
     'boton' => 'Exportar cobros',
     'enlace' => url($plan . '/cuentas?exportar=1'),
     'simbolo' => 'descargar',
     'estilo' => 'btn-outline',
 ]); ?>
<div class="stats-grid three"><?php
echo componente('estadistica', [
    'etiqueta' => 'Saldo por cobrar',
    'valor' => euros($saldoTotal),
    'detalle' => 'Estancias finalizadas y consumiciones',
    'simbolo' => 'cuentas',
    'tono' => 'orange',
]);
echo componente('estadistica', [
    'etiqueta' => 'Cobrado hoy',
    'valor' => euros($cobradoHoy),
    'detalle' => 'Cobros registrados, sin pagos reales',
    'simbolo' => 'cuentas',
]);
echo componente('estadistica', [
    'etiqueta' => 'Cuentas con saldo',
    'valor' => $cuentasPendientes,
    'detalle' => 'Todo vinculado a cada familia',
    'simbolo' => 'familias',
    'tono' => 'yellow',
]);
?></div>
<section class="panel">
  <div class="toolbar">
    <nav class="tabs" aria-label="Consulta de cuentas">
      <a class="<?php echo $pestana === 'abiertas' ? 'selected' : ''; ?>" href="<?php echo escapar(
    url($plan . '/cuentas'),
); ?>">Cuentas abiertas</a>
      <a class="<?php echo $pestana === 'cobros' ? 'selected' : ''; ?>" href="<?php echo escapar(
    url($plan . '/cuentas?estado=cobros'),
); ?>">Historial de cobros</a>
    </nav>
    <form class="search" method="get">
      <input type="hidden" name="estado" value="<?php echo escapar($pestana); ?>" />
      <button type="submit" aria-label="Buscar"><?php echo icono('buscar', 17); ?></button>
      <input name="buscar" placeholder="Buscar familia…" aria-label="Buscar familia" value="<?php echo escapar(
          $busqueda,
      ); ?>" />
    </form>
  </div>
  <?php if ($pestana === 'cobros'): ?>
  <div class="table-scroll">
    <table>
      <thead>
        <tr>
          <th>FAMILIA</th>
          <th>FECHA</th>
          <th>IMPORTE</th>
          <th>MÉTODO</th>
          <th>JUSTIFICANTE</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $filas = 0;
        foreach (array_reverse($estado['cobros']) as $cobro):

            $nombre = Estado::familia($estado, $cobro['familia_id']);
            if (!$consultas->coincide($nombre, $busqueda)) {
                continue;
            }
            $filas++;
            ?>
        <tr>
          <td><strong><?php echo escapar($nombre); ?></strong></td>
          <td><?php echo fecha($cobro['creado_en']); ?> · <?php echo hora(
     $cobro['creado_en'],
 ); ?></td>
          <td><?php echo euros($cobro['importe']); ?></td>
          <td><?php echo ucfirst($cobro['metodo']); ?></td>
          <td><a class="small-btn" href="<?php echo escapar(
              url($plan . '/cuentas?estado=cobros&justificante=' . rawurlencode($cobro['id'])),
          ); ?>"><?php echo icono('cuentas', 14); ?>Ver</a></td>
        </tr>
        <?php
        endforeach;
        ?>
      </tbody>
    </table>
    <?php if (!$filas):
        echo vacio('Aún no hay cobros con ese filtro');
    endif; ?>
  </div>
  <?php else: ?>
  <div class="accounts-list">
    <?php
    $filas = 0;
    foreach ($estado['familias'] as $familia):

        $mesa = null;
        foreach ($estado['mesas'] as $candidata) {
            if ($candidata['familia_id'] === $familia['id']) {
                $mesa = $candidata;
            }
        }
        $jugando = count(Estado::sesionesActivas($estado, $familia['id']));
        $saldo = Estado::saldo($estado, $familia['id']);
        if (
            (!$mesa && !$jugando && $saldo <= 0) ||
            !$consultas->coincide($familia['nombre'] . ' ' . $familia['responsable'], $busqueda)
        ) {
            continue;
        }
        $filas++;
        ?>
    <a class="account-row" href="<?php echo escapar(
        url($plan . '/cuentas?familia=' . rawurlencode($familia['id'])),
    ); ?>">
      <span class="account-icon"><?php echo icono('cuentas', 23); ?></span>
      <span>
        <strong><?php echo escapar($familia['nombre']); ?></strong>
        <small><?php echo $mesa
            ? 'Mesa ' . $mesa['numero']
            : 'Sin mesa asignada'; ?> · <?php echo $jugando
     ? $jugando . ' en juego'
     : 'Sin sesiones activas'; ?></small>
      </span>
      <span class="account-amount">
        <strong><?php echo euros($saldo); ?></strong>
        <small>Ver detalle <?php echo icono('flecha', 13); ?></small>
      </span>
    </a>
    <?php
    endforeach;
    if (!$filas):
        echo vacio('Todo está al día', 'No hay cuentas pendientes para este filtro.');
    endif;
    ?>
  </div>
  <?php endif; ?>
</section>
<?php if ($familiaSeleccionada): ?> <?php
 $familiaId = $familiaSeleccionada['id'];
 $conceptos = array_filter(
     $estado['conceptos'],
     fn(array $concepto): bool => $concepto['familia_id'] === $familiaId,
 );
 $cobros = array_filter(
     $estado['cobros'],
     fn(array $cobro): bool => $cobro['familia_id'] === $familiaId,
 );
 $total = array_sum(array_column($conceptos, 'importe'));
 $pagado = array_sum(array_column($cobros, 'importe'));
 $saldo = $total - $pagado;
 $jugando = count(Estado::sesionesActivas($estado, $familiaId));
 $pendientes = count(Estado::pedidosPendientes($estado, $familiaId));
 $modalidad = in_array($_GET['modalidad'] ?? '', ['total', 'partes', 'importe'], true)
     ? $_GET['modalidad']
     : 'total';
 $partes = max(1, min(20, (int) ($_GET['partes'] ?? 2)));
 ?>
<?php echo componente('modal-inicio', [
    'tituloModal' => $familiaSeleccionada['nombre'],
    'descripcionModal' => 'Una cuenta compartida para el juego y el café.',
    'cerrar' => url($plan . '/cuentas'),
    'ancho' => true,
]); ?>
  <div class="bill-items">
    <?php
    foreach ($conceptos as $concepto): ?>
    <div>
      <span>
        <small><?php echo $concepto['cantidad']; ?>×</small>
        <?php echo escapar($concepto['descripcion']); ?>
      </span>
      <strong><?php echo euros($concepto['importe']); ?></strong>
    </div>
    <?php endforeach;
    if (!$conceptos):
        echo vacio('Todavía no hay consumos registrados');
    endif;
    ?>
  </div>
  <div class="bill-summary">
    <div>
      <span>Total acumulado</span>
      <strong><?php echo euros($total); ?></strong>
    </div>
    <div>
      <span>Ya cobrado</span>
      <span>− <?php echo euros($pagado); ?></span>
    </div>
    <div class="bill-due">
      <span>Pendiente</span>
      <strong><?php echo euros($saldo); ?></strong>
    </div>
  </div>
  <?php if ($jugando || $pendientes): ?>
  <p class="form-note">
    <?php
    echo icono('reloj', 20);
    echo $jugando;
    ?> sesiones activas y <?php echo $pendientes; ?> pedidos sin servir. Finalízalos antes de cobrar. La
    estancia se añade al registrar la salida: 6 € por bloque de 30 minutos iniciado.
  </p>
  <?php endif; ?> <?php if ($saldo > 0): ?>
  <form
    method="post"
    action="<?php echo escapar(url($plan . '/cuentas/cobrar')); ?>"
    data-formulario-asincrono
    data-formulario-cobro
    data-saldo="<?php echo $saldo; ?>"
  >
    <?php echo campoCsrf(); ?>
    <input type="hidden" name="familia_id" value="<?php echo escapar($familiaId); ?>" />
    <h3 class="payment-heading">¿Cómo compartimos la cuenta?</h3>
    <?php echo campo(
        'Cómo cobrar',
        'modalidad',
        $modalidad,
        ['data-modalidad-cobro' => true],
        ['total' => 'Todo junto', 'partes' => 'Partes iguales', 'importe' => 'Otro importe'],
    ); ?>
    <div data-opcion-partes>
      <?php echo campo('Partes pendientes de cobrar', 'partes', $partes, [
          'type' => 'number',
          'min' => 1,
          'max' => 20,
          'required' => true,
          'data-partes-cobro' => true,
      ]); ?>
      <p class="help-text">
        Cada cobro reduce el saldo. Ajustamos la última parte para cuadrar los céntimos.
      </p>
    </div>
    <div data-opcion-importe><?php echo campo('Importe a cobrar (€)', 'importe', '', [
        'type' => 'number',
        'min' => '0.01',
        'max' => number_format($saldo / 100, 2, '.', ''),
        'step' => '0.01',
        'data-importe-cobro' => true,
    ]); ?></div>
    <?php echo campo(
        'Método de pago',
        'metodo',
        $_GET['metodo'] ?? 'tarjeta',
        ['required' => true],
        ['tarjeta' => 'Tarjeta', 'efectivo' => 'Efectivo'],
    ); ?>
    <p class="help-text">Registro de demostración. No se realiza ningún cargo bancario.</p>
    <div class="modal-actions">
      <a class="btn btn-outline" href="<?php echo escapar(url($plan . '/cuentas')); ?>">Cerrar</a>
      <button class="btn" type="submit" <?php echo $jugando || $pendientes ? ' disabled' : ''; ?>>
        Registrar cobro
        <span data-total-cobro></span>
      </button>
    </div>
  </form>
  <?php else: ?>
  <div class="modal-actions">
    <?php echo insignia('Cuenta al día'); ?>
    <a class="btn" href="<?php echo escapar(url($plan . '/cuentas')); ?>">Cerrar</a>
  </div>
  <?php endif; ?> <?php if ($cobros): ?>
  <div class="bill-payments">
    <h4>Cobros registrados</h4>
    <?php foreach ($cobros as $cobro): ?>
    <div>
      <span><?php echo fecha($cobro['creado_en']); ?> · <?php echo hora(
     $cobro['creado_en'],
 ); ?> · <?php echo ucfirst($cobro['metodo']); ?></span>
      <strong><?php echo euros($cobro['importe']); ?></strong>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</dialog>
<?php endif; ?> <?php if ($justificante): ?>
<?php echo componente('modal-inicio', [
    'tituloModal' => 'Un buen rato, bien cerrado',
    'cerrar' => url($plan . '/cuentas?estado=cobros'),
]); ?>
  <div class="receipt-print">
    <img src="<?php echo escapar(url('assets/images/jirafa.svg')); ?>" alt="" />
    <h2>Playlandia Café</h2>
    <p>JUSTIFICANTE DE DEMOSTRACIÓN · NO FISCAL</p>
    <hr />
    <h3><?php echo escapar(Estado::familia($estado, $justificante['familia_id'])); ?></h3>
    <p><?php echo fecha($justificante['creado_en']); ?> · <?php echo hora(
     $justificante['creado_en'],
 ); ?></p>
    <p>Referencia: <?php echo escapar($justificante['id']); ?></p>
    <div class="receipt-amount"><?php echo euros($justificante['importe']); ?></div>
    <p><?php echo ucfirst($justificante['metodo']); ?> · Atendido por <?php echo escapar(
     $justificante['empleado_nombre'],
 ); ?></p>
    <small>
      Este justificante acredita únicamente el importe de este cobro parcial o total en la demo. No es una
      factura ni un cargo real.
    </small>
    <hr />
    <p>Gracias por compartir vuestro tiempo con nosotros ♡</p>
  </div>
  <div class="modal-actions">
    <a class="btn btn-outline" href="<?php echo escapar(
        url($plan . '/cuentas?estado=cobros'),
    ); ?>">Cerrar</a>
    <button class="btn" type="button" data-imprimir>Imprimir</button>
  </div>
</dialog>
<?php endif; ?>
