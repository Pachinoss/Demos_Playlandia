<?php $etiquetas = [
    'pendiente' => 'Pendiente de aprobación',
    'aprobada' => 'Aprobada',
    'rechazada' => 'No aprobada',
    'cancelada' => 'Cancelada al finalizar la sesión',
]; ?>
<section class="family-profile panel">
  <div>
    <p class="section-index">VUESTRA FICHA FAMILIAR</p>
    <h2><?php echo escapar($familia['nombre']); ?></h2>
    <p><?php echo escapar($familia['responsable']); ?> · <?php echo escapar(
     $familia['telefono'],
 ); ?></p>
    <p><?php echo escapar($familia['correo'] ?? ''); ?></p>
  </div>
  <?php echo insignia($activas . ($activas === 1 ? ' niño jugando' : ' niños jugando')); ?>
  <p>El personal puede consultar y corregir vuestra ficha. Si algún dato no es correcto, avísale.</p>
</section>
<h2 class="family-section-title">Los pequeños de la casa</h2>
<div class="family-children-grid">
  <?php foreach ($ninos as $nino):

      $sesion = $nino['sesion'];
      $solicitud = $nino['solicitud'];
      $pendiente = $solicitud && $solicitud['estado'] === 'pendiente';
      $tono = !$sesion
          ? 'gray'
          : ($sesion['restante'] <= 0
              ? 'red'
              : ($sesion['restante'] <= 300
                  ? 'orange'
                  : 'green'));
      ?>
  <article class="family-child-card panel">
    <p class="section-index">PASE DE JUEGO / PLAYLANDIA</p>
    <div class="family-child-head">
      <span class="child-avatar"><?php echo escapar(mb_substr($nino['nombre'], 0, 1)); ?></span>
      <h3><?php echo escapar($nino['nombre']); ?></h3>
      <?php if ($sesion): ?>
      <span class="badge badge-<?php echo $tono; ?>" data-estado-tiempo data-fin="<?php echo escapar(
    $sesion['prevista'],
); ?>">
        <span></span>
        <?php echo $sesion['restante'] <= 0
            ? 'Tiempo excedido'
            : ($sesion['restante'] <= 300
                ? 'Últimos minutos'
                : 'Jugando'); ?>
      </span>
      <?php else:echo insignia('Sin sesión activa', 'gray');endif; ?>
    </div>
    <?php if ($sesion): ?>
    <div class="family-times">
      <div>
        <small>Entrada registrada</small>
        <strong><?php echo hora($sesion['entrada']); ?></strong>
        <span><?php echo fecha($sesion['entrada']); ?></span>
      </div>
      <?php echo icono('flecha', 20); ?>
      <div>
        <small>Salida prevista</small>
        <strong><?php echo hora($sesion['prevista']); ?></strong>
        <span><?php echo fecha($sesion['prevista']); ?></span>
      </div>
    </div>
    <p class="family-countdown" data-cuenta-familiar data-fin="<?php echo escapar(
        $sesion['prevista'],
    ); ?>">
      <?php echo icono('reloj', 20); ?>
      <span data-valor-tiempo></span>
    </p>
    <p class="family-explanation">
      La salida prevista es orientativa. La salida real quedará registrada cuando el personal finalice la
      sesión.
    </p>
    <?php if ($solicitud): ?>
    <p class="family-request-state" role="status">
      Última petición de +15 min:
      <strong><?php echo escapar(
          $etiquetas[$solicitud['estado']] ?? $solicitud['estado'],
      ); ?></strong>
    </p>
    <?php endif; ?>
    <form method="post" action="<?php echo escapar(
        url($plan . '/familia/ampliacion'),
    ); ?>" data-formulario-asincrono>
      <?php echo campoCsrf(); ?>
      <input type="hidden" name="sesion_id" value="<?php echo escapar($sesion['id']); ?>" />
      <button class="btn btn-outline full" type="submit" <?php echo $pendiente ||
      $sesion['minutos'] + 15 > 480
          ? ' disabled'
          : ''; ?>><?php
echo icono('mas', 16);
echo $pendiente ? 'Solicitud pendiente' : 'Solicitar 15 minutos más';
?></button>
    </form>
    <?php else: ?>
    <p class="family-explanation">
      El personal registrará su entrada al comenzar a jugar. Entonces aparecerán aquí la hora de entrada y la
      salida prevista.
    </p>
    <?php endif; ?>
  </article>
  <?php
  endforeach; ?>
</div>
<section class="panel family-history">
  <div class="panel-header">
    <div>
      <h2>Vuestras visitas anteriores</h2>
      <p>La hora de salida real confirma cuándo terminó cada sesión.</p>
    </div>
  </div>
  <div class="table-scroll">
    <table>
      <thead>
        <tr>
          <th>NIÑO/A</th>
          <th>FECHA DE ENTRADA</th>
          <th>ENTRADA</th>
          <th>SALIDA PREVISTA</th>
          <th>SALIDA REAL</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($visitas as $visita):
            $prevista = Playlandia\Models\Estado::salidaPrevista($visita); ?>
        <tr>
          <td><strong><?php echo escapar($visita['nino_nombre']); ?></strong></td>
          <td><?php echo fecha($visita['entrada']); ?></td>
          <td><?php echo hora($visita['entrada']); ?></td>
          <td>
            <?php echo hora($prevista); ?>
            <small class="family-table-date"><?php echo fecha($prevista); ?></small>
          </td>
          <td>
            <?php echo hora($visita['salida']); ?>
            <small class="family-table-date"><?php echo fecha($visita['salida']); ?></small>
          </td>
        </tr>
        <?php
        endforeach; ?>
      </tbody>
    </table>
    <?php if (!$visitas):
        echo vacio(
            'Aquí se guardarán vuestros buenos ratos',
            'Todavía no hay sesiones finalizadas.',
        );
    endif; ?>
  </div>
</section>
