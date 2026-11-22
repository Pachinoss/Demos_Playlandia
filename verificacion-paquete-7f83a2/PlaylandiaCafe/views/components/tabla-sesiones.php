<div class="table-scroll">
  <table>
    <thead>
      <tr>
        <th>PEQUEÑO/A</th>
        <th>ENTRADA</th>
        <th>TIEMPO RESTANTE</th>
        <th>ESTADO</th>
        <?php if ( empty($compacta) ): ?>
        <th>ACCIONES</th>
        <?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($sesiones as $sesion): ?>
      <tr data-sesion="<?php echo escapar($sesion['id']); ?>">
        <td>
          <div class="person-cell">
            <span class="child-avatar avatar-<?php echo ord($sesion['nino_nombre'][0]) % 4; ?>"><?php echo escapar(mb_substr($sesion['nino_nombre'], 0, 1)); ?></span>
            <div>
              <strong><?php echo escapar($sesion['nino_nombre']); ?></strong>
              <small><?php echo escapar($sesion['familia_nombre']); ?></small>
            </div>
          </div>
        </td>
        <td><?php echo hora($sesion['entrada']); ?></td>
        <td>
          <span class="timer timer-<?php echo escapar($sesion['tono']); ?>" data-fin="<?php echo escapar($sesion['prevista']); ?>" data-cronometro>
            <?php echo icono('reloj', 14); ?>
            <span data-valor-tiempo><?php echo escapar(cronometro($sesion['restante'])); ?></span>
          </span>
        </td>
        <td>
          <span class="badge badge-<?php echo escapar($sesion['tono']); ?>" data-estado-tiempo data-fin="<?php echo escapar($sesion['prevista']); ?>">
            <span></span>
            <?php echo escapar($sesion['etiqueta']); ?>
          </span>
        </td>
        <?php if ( empty($compacta) ): ?>
        <td><div class="row-actions"><?php
        echo formularioAccion($plan . '/sesiones/ampliar', ['id' => $sesion['id']], '15 min', 'small-btn', 'mas');
        echo formularioAccion(
          $plan . '/sesiones/salida',
          ['id' => $sesion['id']],
          'Salida',
          'small-btn small-btn-orange',
          'salir',
        );
        ?></div></td>
        <?php endif; ?>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php if (!$sesiones):
    echo vacio('Sin sesiones que mostrar', 'Prueba otro filtro o registra una nueva entrada.');
  endif; ?>
</div>
