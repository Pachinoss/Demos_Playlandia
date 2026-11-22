<?php echo componente('encabezado', [
    'antetitulo' => 'ADMINISTRACIÓN / EQUIPO Y AVISOS',
    'encabezado' => 'Equipo y configuración',
    'descripcion' => 'Gestiona quién puede hacer qué en Playlandia.',
    'boton' => 'Añadir persona',
    'enlace' => url($plan . '/administracion?nueva=1'),
]); ?>
<section class="panel service-form">
  <?php if ($plan === 'profesional'): ?><p><a class="btn btn-outline" href="<?= escapar(
    url($plan . '/mesas'),
) ?>">Gestionar mesas y generar QR</a></p><?php endif; ?>
  <h2>Sonido de las notificaciones</h2><p>Elige el aviso para las solicitudes de tiempo, pedidos y reservas.</p>
  <form method="post" action="<?= escapar(
      url($plan . '/administracion/sonido'),
  ) ?>" data-formulario-asincrono>
    <?= campoCsrf() ?>
    <?php
    $sonidos = [];
    foreach (glob(RAIZ_APLICACION . '/public/sonidos/kenney/Audio/*.ogg') as $archivo) {
        $nombre = basename($archivo);
        $sonidos[$nombre] = ucfirst(str_replace('_', ' ', basename($nombre, '.ogg')));
    }
    ?>
    <?= campo(
        'Sonido del aviso',
        'sonido',
        $estado['sonido_notificacion'] ?? 'confirmation_001.ogg',
        ['data-selector-sonido' => true],
        $sonidos,
    ) ?>
    <div class="portal-links"><button class="btn btn-outline" type="button" data-probar-sonido>Escuchar sonido</button><button class="btn" type="submit">Guardar sonido</button></div>
    <p class="help-text">Activa el sonido en cada dispositivo del personal con el botón superior. Mantén abierta una pantalla del panel para recibir los avisos.</p>
  </form>
</section>
<div class="role-cards">
  <article>
    <?php echo icono('escudo', 24); ?>
    <h3>Responsable</h3>
    <p>Gestiona el equipo<?php echo $plan === 'profesional'
        ? ', el catálogo y los informes'
        : ''; ?>, además de la operativa diaria.</p>
  </article>
  <article>
    <?php echo icono('familias', 24); ?>
    <h3>Empleado</h3>
    <p>Familias, entradas, salidas e historial.<?php echo $plan === 'profesional'
        ? ' También mesas, pedidos y cobros.'
        : ''; ?></p>
  </article>
</div>
<section class="panel">
  <div class="panel-header">
    <h2>El equipo de Playlandia</h2>
    <?php echo insignia(
        count(array_filter($estado['personal'], fn(array $persona): bool => $persona['activo'])) .
            ' personas activas',
    ); ?>
  </div>
  <div class="table-scroll">
    <table>
      <thead>
        <tr>
          <th>NOMBRE</th>
          <th>CORREO</th>
          <th>ROL</th>
          <th>ESTADO</th>
          <th>ACCIONES</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($estado['personal'] as $persona): ?>
        <tr>
          <td>
            <strong><?php echo escapar($persona['nombre']); ?></strong>
            <?php if ($persona['id'] === $usuario['id']): ?>
            <span class="you-label">Tú</span>
            <?php endif; ?>
          </td>
          <td><?php echo escapar($persona['correo']); ?></td>
          <td><?php echo $persona['rol'] === 'responsable' ? 'Responsable' : 'Empleado'; ?></td>
          <td><?php echo insignia(
              $persona['activo'] ? 'Activo' : 'Inactivo',
              $persona['activo'] ? 'green' : 'gray',
          ); ?></td>
          <td>
            <a class="icon-btn" href="<?php echo escapar(
                url($plan . '/administracion?editar=' . rawurlencode($persona['id'])),
            ); ?>" aria-label="Editar <?php echo escapar($persona['nombre']); ?>"><?php echo icono(
    'editar',
    17,
); ?></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<p class="form-note">
  <?php echo icono(
      'escudo',
      20,
  ); ?>Los permisos se comprueban también en el servidor. Esta demo permite explorar ambos roles
  desde el perfil; no uses datos reales.
</p>
<?php if (isset($_GET['nueva']) || $editar): ?>
<?php echo componente('modal-inicio', [
    'tituloModal' => $editar ? 'Editar persona' : 'Bienvenido al equipo',
    'cerrar' => url($plan . '/administracion'),
]); ?>
  <form method="post" action="<?php echo escapar(
      url($plan . '/administracion/guardar'),
  ); ?>" data-formulario-asincrono>
    <?php
    echo campoCsrf();
    if ($editar): ?>
    <input type="hidden" name="id" value="<?php echo escapar($editar['id']); ?>" />
    <?php endif;
    echo campo('Nombre', 'nombre', $editar['nombre'] ?? '', [
        'required' => true,
        'maxlength' => 80,
    ]);
    echo campo('Correo', 'correo', $editar['correo'] ?? '', [
        'type' => 'email',
        'required' => true,
        'maxlength' => 120,
    ]);
    echo campo(
        'Rol',
        'rol',
        $editar['rol'] ?? 'empleado',
        [],
        ['empleado' => 'Empleado', 'responsable' => 'Responsable'],
    );
    ?>
    <label class="checkbox-label">
      <input type="checkbox" name="activo" value="1" <?php echo !$editar || $editar['activo']
          ? ' checked'
          : ''; ?> />
      Acceso activo
    </label>
    <div class="modal-actions">
      <a class="btn btn-outline" href="<?php echo escapar(
          url($plan . '/administracion'),
      ); ?>">Cancelar</a>
      <button class="btn" type="submit">Guardar cambios</button>
    </div>
  </form>
</dialog>
<?php endif; ?>
