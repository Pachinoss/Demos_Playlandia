<?php echo componente('encabezado', [
    'antetitulo' => 'PARQUE / REGISTRO DE ACTIVIDAD',
    'encabezado' => 'Historial de visitas',
    'descripcion' => 'Consulta las visitas finalizadas y sigue el ritmo de tu espacio.',
    'boton' => 'Exportar CSV',
    'enlace' => url(
        $plan .
            '/historial?' .
            http_build_query(['exportar' => 1, 'buscar' => $busqueda, 'dia' => $dia]),
    ),
    'estilo' => 'btn-outline',
    'simbolo' => 'descargar',
]); ?>
<section class="panel">
  <form class="toolbar" method="get">
    <label class="search">
      <?php echo icono('buscar', 17); ?>
      <input
        name="buscar"
        aria-label="Buscar niño o familia"
        placeholder="Buscar niño o familia…"
        value="<?php echo escapar($busqueda); ?>"
      />
    </label>
    <div class="date-filter">
      <label class="sr-only" for="dia-visitas">Filtrar visitas por fecha</label>
      <input id="dia-visitas" type="date" name="dia" value="<?php echo escapar($dia); ?>" />
      <button class="small-btn" type="submit">Filtrar</button>
      <a class="small-btn" href="<?php echo escapar(url($plan . '/historial')); ?>">Ver todas</a>
    </div>
  </form>
  <div class="table-scroll">
    <table>
      <thead>
        <tr>
          <th>NIÑO/A</th>
          <th>FAMILIA</th>
          <th>FECHA</th>
          <th>ENTRADA / SALIDA</th>
          <th>DURACIÓN</th>
          <?php if ($plan === 'profesional'): ?>
          <th>ESTANCIA</th>
          <?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($visitas as $visita): ?>
        <tr>
          <td><strong><?php echo escapar($visita['nino_nombre']); ?></strong></td>
          <td><?php echo escapar($visita['familia_nombre']); ?></td>
          <td><?php echo fecha($visita['entrada']); ?></td>
          <td><?php echo hora($visita['entrada']); ?> → <?php echo hora($visita['salida']); ?></td>
          <td><?php echo $visita['duracion']; ?> min</td>
          <?php if ($plan === 'profesional'): ?>
          <td><?php echo euros($visita['importe']); ?></td>
          <?php endif; ?>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php if (!$visitas):
        echo vacio('Sin visitas para este filtro');
    endif; ?>
  </div>
</section>
