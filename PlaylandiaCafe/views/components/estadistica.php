<article class="stat">
  <div class="stat-top">
    <span><?php echo escapar($etiqueta); ?></span>
    <span class="stat-icon <?php echo escapar($tono ?? ''); ?>"><?php echo icono($simbolo ?? 'familias', 19); ?></span>
  </div>
  <div class="stat-value">
    <?php echo escapar($valor); if (isset($secundario)): ?>
    <small><?php echo escapar($secundario); ?></small>
    <?php endif; ?>
  </div>
  <p class="stat-detail"><?php echo escapar($detalle); ?></p>
  <?php if ( isset($ocupacion) ): ?>
  <div class="occupancy-bar"><span style="width: <?php echo (int) $ocupacion; ?>%"></span></div>
  <?php endif; ?>
</article>
