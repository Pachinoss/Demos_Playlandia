<div class="family-access-grid">
  <section class="family-access-copy">
    <p class="eyebrow">PLAYLANDIA / ÁREA FAMILIAR</p>
    <h1>
      Pequeños juegos.
      <br />
      Grandes
      <br />
      <em>momentos.</em>
    </h1>
    <p>
      Registra a tu familia y consulta desde el móvil a qué hora entra tu hijo y cuándo está prevista su
      salida.
    </p>
    <ul>
      <li><?php echo icono('familias', 19); ?>Una ficha para todos tus pequeños.</li>
      <li><?php echo icono('reloj', 19); ?>Horarios y tiempo de juego a la vista.</li>
      <li><?php echo icono('escudo', 19); ?>El personal controla entradas y salidas.</li>
    </ul>
    <img src="<?php echo escapar(
        url('assets/images/jirafa.svg'),
    ); ?>" alt="La jirafa de Playlandia" />
    <p class="family-demo-note">
      Estás probando una demo. Utiliza datos ficticios. Cada plan tiene cuentas y datos independientes.
    </p>
  </section>
  <section class="family-access-form panel">
    <nav class="tabs" aria-label="Acceso de familias">
      <a class="<?php echo !$registrar ? 'selected' : ''; ?>" href="<?php echo escapar(
    url($plan . '/familia'),
); ?>">Ya tengo cuenta</a>
      <a class="<?php echo $registrar ? 'selected' : ''; ?>" href="<?php echo escapar(
    url($plan . '/familia?registro=1'),
); ?>">Registrar mi familia</a>
    </nav>
    <h2><?php echo $registrar ? '¡Conozcamos a la familia!' : 'Bienvenidos de nuevo'; ?></h2>
    <p><?php echo $registrar
        ? 'El personal verá la ficha que registres y podrá atenderos al llegar.'
        : 'Entra con el correo y la contraseña de tu familia.'; ?></p>
    <div data-error-formulario class="inline-error" role="alert" hidden></div>
    <form method="post" action="<?php echo escapar(
        url($plan . '/familia/' . ($registrar ? 'registro' : 'acceso')),
    ); ?>" data-formulario-asincrono>
      <?php echo campoCsrf(); ?> <?php if ($registrar):
     echo campo('Nombre de la familia', 'nombre', '', [
         'required' => true,
         'maxlength' => 80,
         'placeholder' => 'Familia Martínez',
     ]);
     echo campo('Adulto responsable', 'responsable', '', [
         'required' => true,
         'maxlength' => 100,
         'autocomplete' => 'name',
     ]);
     echo campo('Teléfono de contacto', 'telefono', '', [
         'type' => 'tel',
         'required' => true,
         'minlength' => 7,
         'maxlength' => 25,
         'autocomplete' => 'tel',
     ]);
 endif; ?> <?php echo campo('Correo electrónico', 'correo', '', [
     'type' => 'email',
     'required' => true,
     'maxlength' => 120,
     'autocomplete' => 'username',
 ]); ?> <?php echo campo(
     'Contraseña',
     'contrasena',
     '',
     array_replace(
         [
             'type' => 'password',
             'required' => true,
             'maxlength' => 72,
             'autocomplete' => $registrar ? 'new-password' : 'current-password',
         ],
         $registrar ? ['minlength' => 8] : [],
     ),
 ); ?> <?php if ($registrar): ?>
      <p class="help-text">La contraseña debe tener al menos 8 caracteres (máximo 72 bytes).</p>
      <div data-formulario-ninos>
        <div class="form-section-title">
          <h3>Los pequeños de la casa</h3>
          <button type="button" class="btn btn-subtle" data-anadir-nino><?php echo icono(
              'mas',
              15,
          ); ?>Añadir niño</button>
        </div>
        <div data-lista-ninos><?php echo componente('nino', ['indice' => 0, 'nino' => []]); ?></div>
        <template data-plantilla-nino><?php echo componente('nino', [
            'indice' => '__INDICE__',
            'nino' => [],
        ]); ?></template>
      </div>
      <p class="family-explanation">
        Crear la ficha no reserva plaza ni inicia el tiempo de juego. El personal confirma la entrada según el
        aforo disponible.
      </p>
      <?php endif; ?>
      <button class="btn full" type="submit"><?php
      echo $registrar ? 'Crear cuenta de familia' : 'Entrar a mi familia';
      echo icono('flecha', 17);
      ?></button>
    </form>
  </section>
</div>
