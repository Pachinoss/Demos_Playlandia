<div class="studio-home">
  <a class="skip-link" href="#contenido">Saltar al contenido</a>
  <div class="studio-announcement">Pequeñas aventuras. Grandes momentos en familia. <span aria-hidden="true">✦</span></div>
  <header class="studio-header studio-wrap">
    <?= componente('logotipo') ?>
    <nav aria-label="Navegación principal"><a href="#espacio">El espacio</a><a href="#demos">Explorar demos</a><a class="btn" href="#familias">Área familiar <?= icono(
        'flecha',
    ) ?></a></nav>
  </header>
  <main id="contenido">
    <section class="studio-hero studio-wrap">
      <div class="studio-hero-copy"><p class="studio-overline">PLAYLANDIA CAFÉ / JUGAR ES CRECER</p><h1>Su mundo<br />de aventuras.<br /><span>Tu momento.</span></h1><p>Un lugar donde los pequeños descubren, las familias comparten y un buen café acompaña cada historia.</p><div class="studio-hero-actions"><a class="btn" href="#demos">Conoce Playlandia <?= icono(
          'flecha',
      ) ?></a><a class="studio-link" href="#familias">Ya soy familia ↗</a></div><div class="studio-features"><span><?= icono(
    'familias',
) ?> Juego en familia</span><span><?= icono('cafe') ?> Café y calma</span><span><?= icono(
     'reloj',
 ) ?> Tiempo conectado</span></div></div>
      <div class="studio-hero-collage"><div class="studio-photo"><img src="<?= escapar(
          url('assets/images/jirafa-local.jpg'),
      ) ?>" alt="La jirafa de manchas verdes en la entrada de Playlandia Café" fetchpriority="high" /><span>UN LUGAR PARA SENTIRSE EN CASA</span></div><div class="studio-play-block"><span class="studio-block-label">EL JUEGO<br />EMPIEZA AQUÍ</span><img src="<?= escapar(
    url('assets/images/juego.svg'),
) ?>" alt="Composición de bloques, un arco y una jirafa de juguete" /><span class="studio-block-number">01—∞</span></div><span class="studio-circle" aria-hidden="true">hola<br /><strong>familia.</strong></span></div>
    </section>
    <section class="studio-intro studio-wrap" id="espacio"><span class="studio-section-number">01 / NUESTRA ESENCIA</span><h2>Infancia por naturaleza.<br /><span>Familia por elección.</span></h2><p>La jirafa de la entrada, la luz cálida y el juego compartido. Hemos llevado la personalidad del local a una experiencia digital sencilla, cercana y pensada para todos.</p></section>
    <section class="studio-demos" id="demos"><div class="studio-wrap"><div class="studio-section-heading"><div><p class="studio-overline">02 / DESCUBRE LA EXPERIENCIA</p><h2>Una gestión clara.<br />Más tiempo para disfrutar.</h2></div><p>Dos demos completas.<br />Elige por dónde empezar.</p></div><div class="studio-plan-list">
      <article class="studio-plan"><div class="studio-plan-art basic-art"><span class="studio-plan-id">01</span><img src="<?= escapar(
          url('assets/images/jirafa.svg'),
      ) ?>" alt="" /><span class="block-dot" aria-hidden="true"></span></div><div class="studio-plan-content"><p class="studio-overline">EL PARQUE, ORGANIZADO</p><h3>Básico</h3><p>Todo lo que necesitas para acompañar cada aventura.</p><ul><li>Familias y niños</li><li>Entradas, salidas y tiempo</li><li>Reservas e historial</li><li>Portal familiar</li></ul><div class="studio-plan-actions"><a class="btn" href="<?= escapar(
    url('basico'),
) ?>">Entrar a demo Básica <?= icono('flecha') ?></a><a href="<?= escapar(
    url('basico/familia'),
) ?>">Acceso familiar ↗</a></div></div></article>
      <article class="studio-plan"><div class="studio-plan-art pro-art"><span class="studio-plan-id">02</span><?= icono(
          'cafe',
          95,
      ) ?><span class="block-arch" aria-hidden="true"></span></div><div class="studio-plan-content"><p class="studio-overline">EL PARQUE + LA CAFETERÍA</p><h3>Profesional</h3><p>El juego, el café y las cuentas. Una misma experiencia.</p><ul><li>Todo el plan Básico</li><li>Mesas y pedidos por QR</li><li>Productos y preparación</li><li>Cuentas y estadísticas</li></ul><div class="studio-plan-actions"><a class="btn" href="<?= escapar(
    url('profesional'),
) ?>">Entrar a demo Profesional <?= icono('flecha') ?></a><a href="<?= escapar(
    url('profesional/familia'),
) ?>">Acceso familiar ↗</a></div></div></article>
    </div><p class="studio-demo-note"><?= icono(
        'escudo',
        16,
    ) ?> Demos con datos e importes ficticios. Los cobros no realizan cargos bancarios.</p></div></section>
    <section class="studio-family studio-wrap" id="familias"><div><p class="studio-overline">03 / VUESTRO ESPACIO</p><h2>Sus minutos de juego.<br /><span>Tu tranquilidad.</span></h2><p>Consulta sus sesiones, solicita más tiempo y sigue disfrutando. El personal confirma cada entrada y cada ampliación.</p><div class="studio-family-actions"><a class="btn" href="<?= escapar(
        url('basico/familia'),
    ) ?>">Familias · Básico <?= icono('flecha') ?></a><a class="btn btn-outline" href="<?= escapar(
    url('profesional/familia'),
) ?>">Familias · Profesional <?= icono(
    'flecha',
) ?></a></div><a class="studio-link" href="<?= escapar(
    url('profesional/reserva'),
) ?>">¿Un día especial? Solicita reservar el local ↗</a></div><div class="studio-family-art" aria-hidden="true"><span class="family-art-word">juega.<br />crece.<br /><em>comparte.</em></span><img src="<?= escapar(
    url('assets/images/jirafa.svg'),
) ?>" alt="" /></div></section>
  </main>
  <footer class="studio-footer studio-wrap"><?= componente('logotipo', [
      'pequeno' => true,
  ]) ?><a href="https://www.instagram.com/playlandiacafe/" target="_blank" rel="noopener noreferrer">Síguenos en Instagram ↗</a><span>© <?= date(
    'Y',
) ?> Playlandia Café · Demo</span></footer>
</div>
