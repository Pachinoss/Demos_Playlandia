<?php
$categorias = [];
foreach ($productos as $producto) {
    $categorias[$producto['categoria']][] = $producto;
}
?>
<div class="page-heading"><div><p class="eyebrow">UN CAFÉ Y UN BUEN RATO</p><h1>La carta · Mesa <?= (int) $mesa[
    'numero'
] ?></h1><p>Elige algo rico y te lo llevamos a tu mesa.</p></div><?= insignia(
    'Carta de demostración',
    'yellow',
) ?></div>
<?php if (!$registrado): ?>
<section class="family-notice"><div><strong>¿Quieres tenerlo todo a mano?</strong><p>Registra a tu familia para consultar el tiempo de tus hijos y solicitar más juego.</p><div class="portal-links"><a class="btn" href="<?= escapar(
    url($plan . '/familia?registro=1'),
) ?>">Registrar mi familia</a><a class="btn btn-outline" href="<?= escapar(
    url($plan . '/familia'),
) ?>">Ya tengo cuenta</a><a href="#carta-productos">Continuar sin registro ↓</a></div></div></section>
<?php endif; ?>
<section class="panel service-form" id="carta-productos">
  <h2>¿Qué os apetece?</h2>
  <p>Los pedidos de este QR se añaden a la cuenta de esta mesa. Comprueba el número antes de enviar.</p>
  <?php if ($categorias): ?>
  <nav class="menu-category-nav" aria-label="Categorías de la carta">
    <?php foreach (array_keys($categorias) as $indice => $categoria): ?>
    <a href="#categoria-<?= $indice ?>"><?= escapar($categoria) ?></a>
    <?php endforeach; ?>
  </nav>
  <?php endif; ?>
  <form method="post" action="<?= escapar(
      url($plan . '/carta/pedir'),
  ) ?>" data-formulario-asincrono>
    <?= campoCsrf() ?>
    <input type="hidden" name="qr" value="<?= escapar($mesa['qr']) ?>" />
    <input type="hidden" name="turno" value="<?= (int) ($mesa['turno'] ?? 0) ?>" />
    <?php
    $indice = 0;
    foreach ($categorias as $categoria => $grupo): ?>
    <h2 class="menu-category-heading" id="categoria-<?= $indice++ ?>"><?= escapar(
    $categoria,
) ?></h2>
    <div class="menu-grid">
      <?php foreach ($grupo as $p): ?>
      <article class="menu-product">
        <span class="menu-pictogram" aria-hidden="true"><?= componente('producto-icono', [
            'nombre' => $p['icono'],
        ]) ?></span>
        <h3><?= escapar($p['nombre']) ?></h3>
        <p><?= escapar($p['categoria']) ?> · <strong><?= euros($p['precio']) ?></strong></p>
        <?= campo('Cantidad de ' . $p['nombre'], 'cantidades[' . $p['id'] . ']', '0', [
            'type' => 'number',
            'min' => 0,
            'max' => 30,
            'inputmode' => 'numeric',
            'data-precio-carta' => $p['precio'],
        ]) ?>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endforeach;
    ?>
    <?php if (!$productos):
        echo vacio(
            'La carta está descansando',
            'Todavía no hay productos disponibles. Consulta con el personal.',
        );
    endif; ?>
    <?= campo('Nota para el pedido (opcional)', 'nota', '', [
        'maxlength' => 300,
        'placeholder' => 'Por ejemplo: café sin azúcar',
    ]) ?>
    <p class="demo-menu-note">Productos y precios ficticios para la demo. El pedido no realiza ningún cargo bancario.</p>
    <div class="portal-links menu-order-total"><strong data-total-carta aria-live="polite">Total: 0,00 €</strong><button type="submit" class="btn" <?= !$productos
        ? 'disabled'
        : '' ?>>Enviar pedido a mi mesa <?= icono('flecha', 17) ?></button></div>
  </form>
</section>
