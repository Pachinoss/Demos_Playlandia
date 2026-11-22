<article class="stat metric-<?= escapar($tono ?? 'green') ?>">
  <div class="metric-symbol"><?= icono($simbolo ?? 'familias', 22) ?></div>
  <div class="metric-body"><p class="metric-label"><?= escapar(
      $etiqueta,
  ) ?></p><div class="stat-value">
    <?php echo escapar($valor); ?>
    <?php if (isset($secundario)): ?>
      <small><?= escapar($secundario) ?></small>
    <?php endif; ?>
  </div><p class="stat-detail"><?= escapar($detalle) ?></p></div>
  <?php if (
      isset($ocupacion)
  ): ?><div class="occupancy-bar"><span style="width: <?= (int) $ocupacion ?>%"></span></div><?php endif; ?>
</article>
