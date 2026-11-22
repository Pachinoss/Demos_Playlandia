<?php echo componente('encabezado', [
    'antetitulo' => 'CAFETERÍA / PREPARACIÓN Y SERVICIO',
    'encabezado' => 'Gestión de pedidos',
    'descripcion' => 'Comandas organizadas por estado, desde la mesa hasta el servicio.',
    'boton' => 'Nuevo pedido',
    'enlace' => url($plan . '/pedidos?nuevo=1'),
]); ?>
<nav class="tabs pestañas-pedidos" aria-label="Estado de los pedidos">
  <a href="<?php echo escapar(url($plan . '/pedidos')); ?>" class="<?php echo $pestana !==
'servidos'
    ? 'selected'
    : ''; ?>">
    En marcha
    <span><?php echo count(
        array_filter(
            $estado['pedidos'],
            fn(array $pedido): bool => $pedido['estado'] !== 'servido',
        ),
    ); ?></span>
  </a>
  <a href="<?php echo escapar(
      url($plan . '/pedidos?estado=servidos'),
  ); ?>" class="<?php echo $pestana === 'servidos' ? 'selected' : ''; ?>">Servidos</a>
</nav>
<div data-actualizar="<?php echo escapar(
    url($plan . '/pedidos?fragmento=1&estado=' . rawurlencode($pestana)),
); ?>" data-intervalo="15000"><?php require __DIR__ . '/pedidos-lista.php'; ?></div>
<?php if (isset($_GET['nuevo'])): ?> <?php
 $mesas = [];
 foreach ($estado['mesas'] as $mesa) {
     if ($mesa['familia_id']) {
         $mesas[$mesa['id']] =
             'Mesa ' .
             $mesa['numero'] .
             ' · ' .
             Playlandia\Models\Estado::familia($estado, $mesa['familia_id']);
     }
 }
 $categorias = array_unique(
     array_column(
         array_filter($estado['productos'], fn(array $producto): bool => $producto['activo']),
         'categoria',
     ),
 );
 ?>
<?php echo componente('modal-inicio', [
    'tituloModal' => 'Un pedido de buenos momentos',
    'descripcionModal' => 'Elige la mesa y añade sus favoritos.',
    'cerrar' => url($plan . '/pedidos'),
    'ancho' => true,
]); ?>
  <form method="post" action="<?php echo escapar(
      url($plan . '/pedidos/crear'),
  ); ?>" data-formulario-asincrono data-formulario-pedido>
    <?php echo campoCsrf(); ?> <?php
 echo campo(
     'Mesa',
     'mesa_id',
     (string) ($_GET['mesa'] ?? (array_key_first($mesas) ?? '')),
     ['required' => true],
     $mesas,
 );
 if (!$mesas): ?>
    <p class="form-note">Asigna primero una familia a una mesa.</p>
    <?php endif;
 ?>
    <div class="category-tabs">
      <button class="selected" type="button" data-categoria="">Todos</button>
      <?php foreach ($categorias as $categoria): ?>
      <button type="button" data-categoria="<?php echo escapar($categoria); ?>"><?php echo escapar(
    $categoria,
); ?></button>
      <?php endforeach; ?>
    </div>
    <div class="product-picker">
      <?php foreach ($estado['productos'] as $producto):
          if (!$producto['activo']) {
              continue;
          } ?>
      <div class="picker-row" data-producto data-categoria-producto="<?php echo escapar(
          $producto['categoria'],
      ); ?>">
        <span class="product-icon product-<?php echo escapar(
            $producto['icono'],
        ); ?>" aria-hidden="true"><?php echo componente('producto-icono', [
    'nombre' => $producto['icono'],
]); ?></span>
        <div>
          <strong><?php echo escapar($producto['nombre']); ?></strong>
          <small><?php echo euros($producto['precio']); ?></small>
        </div>
        <div class="stepper">
          <button type="button" data-cantidad="-1" aria-label="Quitar <?php echo escapar(
              $producto['nombre'],
          ); ?>">−</button>
          <input
            type="number"
            min="0"
            max="30"
            value="0"
            name="cantidades[<?php echo escapar($producto['id']); ?>]"
            aria-label="Cantidad de <?php echo escapar($producto['nombre']); ?>"
            data-precio="<?php echo $producto['precio']; ?>"
          />
          <button type="button" data-cantidad="1" aria-label="Añadir <?php echo escapar(
              $producto['nombre'],
          ); ?>"><?php echo icono('mas', 15); ?></button>
        </div>
      </div>
      <?php
      endforeach; ?>
    </div>
    <?php echo campo('Una nota para la barra (opcional)', 'nota', '', [
        'maxlength' => 300,
        'placeholder' => 'Sin azúcar, leche de avena…',
    ]); ?>
    <div class="modal-actions">
      <strong class="cart-total">
        Total:
        <span data-total-pedido>0,00 €</span>
      </strong>
      <a class="btn btn-outline" href="<?php echo escapar(url($plan . '/pedidos')); ?>">Cancelar</a>
      <button class="btn" type="submit" <?php echo !$mesas
          ? ' disabled'
          : ''; ?>>Enviar pedido <?php echo icono('flecha', 17); ?></button>
    </div>
  </form>
</dialog>
<?php endif; ?>
