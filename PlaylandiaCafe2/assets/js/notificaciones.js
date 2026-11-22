export function iniciarNotificaciones() {
  const ruta = document.body.dataset.notificaciones;
  if (!ruta) return;
  const carpeta = document.body.dataset.sonidos;
  const boton = document.querySelector('[data-activar-sonido]');
  const conexion = document.querySelector('[data-estado-conexion]');
  const lista = document.querySelector('[data-lista-avisos]');
  const audio = new Audio();
  audio.preload = 'auto';
  let habilitado = sessionStorage.getItem('playlandia-audio') === 'si';
  if (habilitado) boton.textContent = 'Sonido activado · Probar aviso';
  let sonido = 'confirmation_001.ogg';
  let conocidos = null;
  let firma = '';
  let ocupado = false;
  let ultimoExito = Date.now();
  async function reproducir(nombre = sonido) {
    audio.src = carpeta + encodeURIComponent(nombre);
    audio.currentTime = 0;
    await audio.play();
  }
  boton.addEventListener('click', async () => {
    try {
      await reproducir();
      habilitado = true;
      sessionStorage.setItem('playlandia-audio', 'si');
      boton.textContent = 'Sonido activado · Probar aviso';
    } catch {
      boton.textContent = 'Activar sonido (comprueba el audio)';
    }
  });
  document.querySelector('[data-probar-sonido]')?.addEventListener('click', async () => {
    try {
      await reproducir(document.querySelector('[data-selector-sonido]').value);
    } catch {
      conexion.textContent =
        'No se pudo reproducir el audio. Comprueba los permisos del navegador.';
    }
  });
  async function consultar() {
    if (ocupado) return;
    ocupado = true;
    try {
      const respuesta = await fetch(ruta, {
        credentials: 'same-origin',
        cache: 'no-store',
        headers: { Accept: 'application/json' },
        signal: AbortSignal.timeout(5000),
      });
      if (!respuesta.ok) throw new Error();
      const datos = await respuesta.json();
      sonido = datos.sonido;
      const ids = datos.avisos.map((a) => a.id);
      const nuevos = conocidos && ids.some((id) => !conocidos.has(id));
      const nuevaFirma = JSON.stringify(datos.avisos);
      if (nuevaFirma !== firma) {
        lista.replaceChildren(
          ...datos.avisos.map((aviso) => {
            const enlace = document.createElement('a');
            enlace.href = aviso.url;
            enlace.textContent = aviso.texto + ' →';
            enlace.className = 'live-notification';
            return enlace;
          }),
        );
        if (conocidos) document.dispatchEvent(new CustomEvent('datos:actualizados'));
        firma = nuevaFirma;
      }
      conocidos = new Set(ids);
      conexion.textContent = ids.length
        ? `${ids.length} solicitudes pendientes · conectado`
        : 'Sin solicitudes pendientes · conectado';
      ultimoExito = Date.now();
      if (nuevos && habilitado) {
        try {
          await reproducir();
        } catch {
          habilitado = false;
          boton.textContent = 'Reactivar sonido de avisos';
        }
      }
    } catch {
      conexion.textContent = 'Sin conexión con los avisos. Reintentando…';
    } finally {
      ocupado = false;
    }
  }
  consultar();
  // Una petición corta cada segundo evita bloquear Apache/PHP o retener la sesión de la familia.
  setInterval(consultar, 1000);
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) consultar();
  });
  window.addEventListener('online', consultar);
  setInterval(() => {
    if (Date.now() - ultimoExito > 7000)
      conexion.textContent = 'Sin conexión con los avisos. Reintentando…';
  }, 3000);
}
