<?php // La vista que incluye esta cabecera aporta el contenido y cierra </dialog>.
?>
<dialog
  class="modal <?= !empty($ancho) ? 'modal-wide' : '' ?>"
  data-modal
  data-cerrar="<?= escapar($cerrar) ?>"
  aria-label="<?= escapar($tituloModal) ?>"
  open
>
  <div class="modal-head">
    <div>
      <p class="eyebrow">PLAYLANDIA CAFÉ</p>
      <h2><?= escapar($tituloModal) ?></h2>
      <?php if (!empty($descripcionModal)): ?>
        <p><?= escapar($descripcionModal) ?></p>
      <?php endif; ?>
    </div>
    <a class="icon-btn" href="<?= escapar($cerrar) ?>" aria-label="Cerrar ventana">
      <?= icono('cerrar', 20) ?>
    </a>
  </div>
  <div data-error-formulario role="alert" class="inline-error" hidden></div>
