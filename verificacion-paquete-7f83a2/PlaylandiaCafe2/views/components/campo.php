<?php $identificador = 'campo-' . preg_replace('/[^a-zA-Z0-9_-]/', '-', $nombre); ?>
<div class="field">
  <label for="<?= escapar($identificador) ?>"><?= escapar($etiqueta) ?></label>

  <?php if ($opciones !== null): ?>
    <select
      id="<?= escapar($identificador) ?>"
      name="<?= escapar($nombre) ?>"
      <?= atributosHtml($atributos) ?>
    >
      <?php foreach ($opciones as $clave => $texto): ?>
        <option value="<?= escapar($clave) ?>" <?= seleccionado($valor, $clave) ?>>
          <?= escapar($texto) ?>
        </option>
      <?php endforeach; ?>
    </select>
  <?php else: ?>
    <input
      id="<?= escapar($identificador) ?>"
      name="<?= escapar($nombre) ?>"
      value="<?= escapar($valor) ?>"
      <?= atributosHtml($atributos) ?>
    >
  <?php endif; ?>
</div>
