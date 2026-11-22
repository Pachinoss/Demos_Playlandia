<div class="page-heading"><div><p class="eyebrow">VUESTRO DÍA ESPECIAL</p><h1>Reserva el local</h1><p>Cumpleaños, celebraciones y buenos momentos. Disponible desde el Plan Básico.</p></div></div>
<section class="panel service-form">
  <h2>Cuéntanos qué estáis preparando</h2>
  <p>Solicita un horario para el local. El equipo te llamará para confirmar la reserva y sus condiciones.</p>
  <form method="post" action="<?= escapar(url($plan . '/reserva')) ?>" data-formulario-asincrono>
    <?= campoCsrf() ?>
    <div class="form-grid">
      <?= campo('Nombre de contacto', 'nombre', '', [
          'required' => true,
          'maxlength' => 100,
          'autocomplete' => 'name',
      ]) ?>
      <?= campo('Teléfono', 'telefono', '', [
          'type' => 'tel',
          'required' => true,
          'maxlength' => 25,
          'autocomplete' => 'tel',
      ]) ?>
      <?= campo('Inicio de la reserva', 'inicio', '', [
          'type' => 'datetime-local',
          'required' => true,
          'data-reserva-fecha' => true,
      ]) ?>
      <?= campo('Fin de la reserva', 'fin', '', [
          'type' => 'datetime-local',
          'required' => true,
          'data-reserva-fecha' => true,
      ]) ?>
      <?= campo('Número de asistentes', 'personas', '10', [
          'type' => 'number',
          'min' => 1,
          'max' => 60,
          'required' => true,
      ]) ?>
      <?= campo('Celebración y detalles (opcional)', 'nota', '', ['maxlength' => 500]) ?>
    </div>
    <p class="family-explanation">Enviar la solicitud no inicia sesiones infantiles. El horario queda pendiente de confirmación por el personal.</p>
    <button class="btn" type="submit">Solicitar reserva del local</button>
  </form>
</section>
