<?php echo componente('encabezado', [
    'antetitulo' => 'CAFETERÍA / CATÁLOGO',
    'encabezado' => 'Productos y disponibilidad',
    'descripcion' => 'Gestiona la carta, las categorías y los precios de la demo.',
    'boton' => 'Nuevo producto',
    'enlace' => url($plan . '/productos?nuevo=1'),
]); ?>
<section class="panel">
  <div class="toolbar">
    <h2>
      Productos
      <span class="count-bubble"><?php echo count($estado['productos']); ?></span>
    </h2>
    <form method="get" class="search">
      <button type="submit" aria-label="Buscar"><?php echo icono('buscar', 17); ?></button>
      <input
        name="buscar"
        aria-label="Buscar producto o categoría"
        placeholder="Buscar producto o categoría…"
        value="<?php echo escapar($busqueda); ?>"
      />
    </form>
  </div>
  <div class="table-scroll">
    <table>
      <thead>
        <tr>
          <th>PRODUCTO</th>
          <th>CATEGORÍA</th>
          <th>PRECIO</th>
          <th>DISPONIBILIDAD</th>
          <th>ACCIONES</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($productos as $producto): ?>
        <tr>
          <td>
            <div class="person-cell">
              <span class="product-icon product-<?php echo escapar(
                  $producto['icono'],
              ); ?>" aria-hidden="true"><?php echo componente('producto-icono', [
    'nombre' => $producto['icono'],
]); ?></span>
              <strong><?php echo escapar($producto['nombre']); ?></strong>
            </div>
          </td>
          <td><?php echo escapar($producto['categoria']); ?></td>
          <td><?php echo euros($producto['precio']); ?></td>
          <td><?php echo insignia(
              $producto['activo'] ? 'Disponible' : 'No disponible',
              $producto['activo'] ? 'green' : 'gray',
          ); ?></td>
          <td>
            <a class="icon-btn" href="<?php echo escapar(
                url($plan . '/productos?editar=' . rawurlencode($producto['id'])),
            ); ?>" aria-label="Editar <?php echo escapar($producto['nombre']); ?>"><?php echo icono(
    'editar',
    17,
); ?></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php if (!$productos):
        echo vacio('No hay productos con ese nombre');
    endif; ?>
  </div>
</section>
<?php if (isset($_GET['nuevo']) || $editar): ?>
<?php echo componente('modal-inicio', [
    'tituloModal' => $editar ? 'Un pequeño ajuste en la carta' : 'Una nueva propuesta',
    'cerrar' => url($plan . '/productos'),
]); ?>
  <form method="post" action="<?php echo escapar(
      url($plan . '/productos/guardar'),
  ); ?>" data-formulario-asincrono>
    <?php
    echo campoCsrf();
    if ($editar): ?>
    <input type="hidden" name="id" value="<?php echo escapar($editar['id']); ?>" />
    <?php endif;
    ?> <?php echo campo('Nombre del producto', 'nombre', $editar['nombre'] ?? '', [
     'required' => true,
     'maxlength' => 100,
 ]); ?>
    <div class="form-grid">
      <?php echo campo('Categoría', 'categoria', $editar['categoria'] ?? 'Cafés', [
          'required' => true,
          'maxlength' => 40,
          'list' => 'categorias',
      ]); ?>
      <datalist id="categorias">
        <option>Cafés</option>
        <option>Bebidas</option>
        <option>Dulces</option>
        <option>Salados</option>
      </datalist>
      <?php echo campo(
          'Precio (€)',
          'precio',
          number_format(($editar['precio'] ?? 0) / 100, 2, '.', ''),
          ['type' => 'number', 'min' => '0.01', 'max' => 500, 'step' => '0.01', 'required' => true],
      ); ?>
    </div>
    <?php echo campo(
        'Ilustración',
        'icono',
        $editar['icono'] ?? 'coffee',
        [],
        [
            'coffee' => 'Café',
            'juice' => 'Zumo',
            'water' => 'Agua',
            'cake' => 'Tarta',
            'croissant' => 'Croissant',
            'toast' => 'Tostada',
            'sandwich' => 'Sándwich',
        ],
    ); ?>
    <label class="checkbox-label">
      <input type="checkbox" name="activo" value="1" <?php echo !$editar || $editar['activo']
          ? ' checked'
          : ''; ?> />
      Disponible para pedir
    </label>
    <div class="modal-actions">
      <a class="btn btn-outline" href="<?php echo escapar(
          url($plan . '/productos'),
      ); ?>">Cancelar</a>
      <button class="btn" type="submit">Guardar producto</button>
    </div>
  </form>
</dialog>
<?php endif; ?>
