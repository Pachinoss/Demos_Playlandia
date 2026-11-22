<?php echo componente('encabezado', [
    'antetitulo' => 'COMUNIDAD / FAMILIAS Y NIÑOS',
    'encabezado' => 'Gestión de familias',
    'descripcion' => 'Responsables, contacto y pequeños. Toda la información en su ficha.',
    'boton' => 'Nueva familia',
    'enlace' => url($plan . '/familias?nueva=1'),
    'simbolo' => 'familias',
]); ?>
<section class="panel">
  <div class="toolbar">
    <h2>
      Familias registradas
      <span class="count-bubble"><?php echo count($estado['familias']); ?></span>
    </h2>
    <form class="search" method="get" action="<?php echo escapar(url($plan . '/familias')); ?>">
      <label class="sr-only" for="buscar-familias">Buscar familia, niño, correo o teléfono</label>
      <button aria-label="Buscar" type="submit"><?php echo icono('buscar', 17); ?></button>
      <input
        id="buscar-familias"
        name="buscar"
        value="<?php echo escapar($busqueda); ?>"
        placeholder="Buscar familia, niño o teléfono…"
      />
    </form>
  </div>
  <div class="table-scroll">
    <table>
      <thead>
        <tr>
          <th>FAMILIA</th>
          <th>ADULTO RESPONSABLE</th>
          <th>CONTACTO</th>
          <th>PEQUEÑOS</th>
          <th>FICHA</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($familias as $indice => $familia): ?>
        <tr>
          <td>
            <div class="person-cell">
              <span class="child-avatar avatar-<?php echo $indice % 4; ?>"><?php echo icono(
    'familias',
    18,
); ?></span>
              <div>
                <strong><?php echo escapar($familia['nombre']); ?></strong>
                <?php if (($familia['origen'] ?? '') === 'familia'): ?>
                <small>Registrada por la familia</small>
                <?php endif; ?>
              </div>
            </div>
          </td>
          <td><?php echo escapar($familia['responsable']); ?></td>
          <td>
            <a href="tel:<?php echo escapar($familia['telefono']); ?>"><?php echo escapar(
    $familia['telefono'],
); ?></a>
            <?php if (isset($familia['correo'])): ?>
            <small class="family-table-date"><?php echo escapar($familia['correo']); ?></small>
            <?php endif; ?>
          </td>
          <td>
            <div class="children-tags">
              <?php foreach ($familia['ninos'] as $nino): ?>
              <span title="<?php echo escapar(
                  $nino['observaciones'] ?: 'Nacimiento: ' . fecha($nino['fecha_nacimiento']),
              ); ?>"><?php echo escapar($nino['nombre']); ?></span>
              <?php endforeach; ?>
            </div>
          </td>
          <td>
            <a class="icon-btn" href="<?php echo escapar(
                url($plan . '/familias?editar=' . rawurlencode($familia['id'])),
            ); ?>" aria-label="Editar <?php echo escapar($familia['nombre']); ?>"><?php echo icono(
    'editar',
    17,
); ?></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php if (!$familias):
        echo vacio('No encontramos esa familia', 'Prueba con otro nombre o añade una nueva ficha.');
    endif; ?>
  </div>
</section>
<?php if (isset($_GET['nueva']) || $editar): ?>
<?php echo componente('modal-inicio', [
    'tituloModal' => $editar ? 'Una familia, muchos detalles' : 'Conozcamos a la familia',
    'descripcionModal' => 'Los datos que hacen cada bienvenida más fácil.',
    'cerrar' => url($plan . '/familias'),
    'ancho' => true,
]); ?>
  <form method="post" action="<?php echo escapar(
      url($plan . '/familias/guardar'),
  ); ?>" data-formulario-asincrono>
    <?php
    echo campoCsrf();
    if ($editar): ?>
    <input type="hidden" name="id" value="<?php echo escapar($editar['id']); ?>" />
    <?php endif;
    ?>
    <div class="form-grid"><?php
    echo campo('Nombre de familia', 'nombre', $editar['nombre'] ?? '', [
        'required' => true,
        'maxlength' => 80,
        'placeholder' => 'Familia Martínez',
    ]);
    echo campo('Adulto responsable', 'responsable', $editar['responsable'] ?? '', [
        'required' => true,
        'maxlength' => 100,
    ]);
    echo campo('Teléfono de contacto', 'telefono', $editar['telefono'] ?? '', [
        'type' => 'tel',
        'required' => true,
        'minlength' => 7,
        'maxlength' => 25,
    ]);
    ?></div>
    <div data-formulario-ninos>
      <div class="form-section-title">
        <h3>Los pequeños de la casa</h3>
        <button type="button" class="btn btn-subtle" data-anadir-nino><?php echo icono(
            'mas',
            15,
        ); ?>Añadir niño</button>
      </div>
      <div data-lista-ninos><?php foreach (
          $editar['ninos'] ?? [['nombre' => '', 'fecha_nacimiento' => '', 'observaciones' => '']]
          as $indice => $nino
      ):
          echo componente('nino', compact('nino', 'indice'));
      endforeach; ?></div>
      <template data-plantilla-nino><?php echo componente('nino', [
          'nino' => [],
          'indice' => '__INDICE__',
      ]); ?></template>
    </div>
    <div class="modal-actions">
      <a class="btn btn-outline" href="<?php echo escapar(
          url($plan . '/familias'),
      ); ?>">Cancelar</a>
      <button class="btn" type="submit">Guardar familia <?php echo icono('bien', 17); ?></button>
    </div>
  </form>
</dialog>
<?php endif; ?>
