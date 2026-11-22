<?php $numero = is_int($indice) ? $indice + 1 : '__NUMERO__'; ?>
<div class="child-form" data-nino>
  <?php if (!empty($nino['id'])): ?>
  <input type="hidden" name="ninos[<?php echo escapar($indice); ?>][id]" value="<?php echo escapar($nino['id']); ?>" />
  <?php endif; ?>
  <div class="form-grid"><?php echo campo('Nombre del niño/a ' . $numero, 'ninos[' . $indice . '][nombre]', $nino['nombre'] ?? '', [
    'required' => true,
    'maxlength' => 60,
  ]); ?> <?php echo campo(
    'Fecha de nacimiento del niño/a ' . $numero,
    'ninos[' . $indice . '][fecha_nacimiento]',
    $nino['fecha_nacimiento'] ?? '',
    ['type' => 'date', 'required' => true, 'min' => '2000-01-01', 'max' => date('Y-m-d')],
  ); ?></div>
  <?php echo campo(
    'Observaciones del niño/a ' . $numero . ' (opcional)',
    'ninos[' . $indice . '][observaciones]',
    $nino['observaciones'] ?? '',
    ['maxlength' => 500, 'placeholder' => 'Algo que debamos saber'],
  ); ?>
  <button type="button" class="text-danger" data-quitar-nino><?php echo icono('cerrar', 13); ?>Quitar niño</button>
</div>
