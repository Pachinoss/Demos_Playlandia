<?php $ocupacion = count(Playlandia\Models\Estado::sesionesActivas($estado)); ?>
<div class="page-heading">
  <div>
    <p class="eyebrow">INFORMES / RESULTADOS DEL LOCAL</p>
    <h1>Actividad y resultados</h1>
    <p>Visitas, ocupación y cobros registrados por periodo.</p>
  </div>
  <form class="heading-actions" method="get">
    <label class="sr-only" for="periodo-informes">Periodo de estadísticas</label>
    <select id="periodo-informes" name="periodo" class="period-select">
      <?php foreach (
          [7 => 'Últimos 7 días', 30 => 'Últimos 30 días', 1 => 'Hoy']
          as $valor => $texto
      ): ?>
      <option value="<?php echo $valor; ?>" <?php echo seleccionado(
    $periodo,
    $valor,
); ?>><?php echo $texto; ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-outline" type="submit">Consultar</button>
    <a class="btn btn-outline" href="<?php echo escapar(
        url($plan . '/estadisticas?exportar=1&periodo=' . $periodo),
    ); ?>"><?php echo icono('descargar', 17); ?>Exportar</a>
  </form>
</div>
<div class="stats-grid four"><?php
echo componente('estadistica', [
    'etiqueta' => 'Ingresos cobrados',
    'valor' => euros($estadisticas['ingresos']),
    'detalle' => $estadisticas['cobros'] . ' cobros registrados',
    'simbolo' => 'grafico',
]);
echo componente('estadistica', [
    'etiqueta' => 'Visitas',
    'valor' => $estadisticas['visitas'],
    'detalle' => 'Entradas registradas en el periodo',
    'simbolo' => 'familias',
    'tono' => 'yellow',
]);
echo componente('estadistica', [
    'etiqueta' => 'Cobro medio',
    'valor' => euros($estadisticas['media']),
    'detalle' => 'Importe medio por cobro',
    'simbolo' => 'cuentas',
    'tono' => 'orange',
]);
echo componente('estadistica', [
    'etiqueta' => 'Ocupación actual',
    'valor' => round(($ocupacion / 25) * 100) . ' %',
    'detalle' => $ocupacion . ' de 25 plazas',
    'simbolo' => 'mesas',
]);
?></div>
<div class="statistics-columns">
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>Cada día suma</h2>
        <p>Ingresos cobrados en el periodo seleccionado.</p>
      </div>
      <?php echo insignia(euros($estadisticas['ingresos'])); ?>
    </div>
    <div class="chart" role="img" aria-label="Gráfico de cobros diarios. Total <?php echo escapar(
        euros($estadisticas['ingresos']),
    ); ?>">
      <div class="chart-axis">
        <span><?php echo euros($estadisticas['maximo']); ?></span>
        <span><?php echo euros((int) round($estadisticas['maximo'] / 2)); ?></span>
        <span>0 €</span>
      </div>
      <div class="chart-bars">
        <?php foreach ($estadisticas['dias'] as $indice => $dia): ?>
        <div class="chart-column">
          <div class="chart-bar-track">
            <div class="chart-bar" style="height: <?php echo max(
                1,
                (int) round(($dia['importe'] / $estadisticas['maximo']) * 100),
            ); ?>%" title="<?php echo escapar(
    fecha($dia['fecha']) . ': ' . euros($dia['importe']),
); ?>">
              <span><?php echo euros($dia['importe']); ?></span>
            </div>
          </div>
          <small><?php echo $periodo <= 7 || $indice % 5 === 0
              ? (new DateTimeImmutable($dia['fecha']))->format('d/m')
              : ''; ?></small>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="chart-caption">
      <span class="status-dot"></span>
      Cobros registrados · euros · fechas locales
    </div>
  </section>
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2>Los favoritos de la casa</h2>
        <p>Productos de pedidos servidos.</p>
      </div>
      <?php echo icono('cafe', 20); ?>
    </div>
    <div class="ranking">
      <?php
      foreach (array_slice($estadisticas['productos'], 0, 6) as $indice => $producto): ?>
      <div class="rank-item">
        <span class="rank-number"><?php echo str_pad(
            (string) ($indice + 1),
            2,
            '0',
            STR_PAD_LEFT,
        ); ?></span>
        <div>
          <strong><?php echo escapar($producto['nombre']); ?></strong>
          <small><?php echo $producto['cantidad']; ?> unidades · <?php echo euros(
     $producto['importe'],
 ); ?></small>
          <div class="rank-track"><span style="width: <?php echo (int) round(
              ($producto['cantidad'] / $estadisticas['productos'][0]['cantidad']) * 100,
          ); ?>%"></span></div>
        </div>
      </div>
      <?php endforeach;
      if (!$estadisticas['productos']):
          echo vacio('Los favoritos están por llegar', 'Sirve un pedido para verlo aquí.');
      endif;
      ?>
    </div>
  </section>
</div>
<section class="panel">
  <div class="panel-header">
    <div>
      <h2>El detalle de cada día</h2>
      <p>Visitas e ingresos del periodo.</p>
    </div>
  </div>
  <div class="table-scroll">
    <table>
      <thead>
        <tr>
          <th>FECHA</th>
          <th>VISITAS</th>
          <th>COBRADO</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (array_reverse($estadisticas['dias']) as $dia):
            if (!$dia['importe'] && !$dia['visitas']) {
                continue;
            } ?>
        <tr>
          <td><?php echo fecha($dia['fecha']); ?></td>
          <td><?php echo $dia['visitas']; ?></td>
          <td><strong><?php echo euros($dia['importe']); ?></strong></td>
        </tr>
        <?php
        endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<p class="help-text">
  <?php echo icono(
      'escudo',
      15,
  ); ?>Los ingresos reflejan cobros registrados. Los pedidos pendientes no se contabilizan como
  ingresos.
</p>
