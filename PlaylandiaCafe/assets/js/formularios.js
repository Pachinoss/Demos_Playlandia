const pendientes = new WeakSet();

export function mostrarError(formulario, mensaje) {
  const contenedor = formulario?.closest('dialog, .family-access-form');
  const aviso =
    contenedor?.querySelector('[data-error-formulario]') ||
    document.querySelector('#aviso-operacion');
  if (!aviso) return;
  aviso.textContent = mensaje;
  aviso.hidden = false;
  aviso.classList.add('toast-error');
}

export function prepararFormularios() {
  document.addEventListener('submit', async (evento) => {
    const formulario = evento.target;
    if (
      !(formulario instanceof HTMLFormElement) ||
      !formulario.matches('[data-formulario-asincrono]')
    )
      return;
    evento.preventDefault();
    if (pendientes.has(formulario)) return;

    pendientes.add(formulario);
    const botones = [...formulario.querySelectorAll('button[type="submit"]')];
    const datos = new FormData(formulario);
    botones.forEach((boton) => {
      boton.disabled = true;
    });
    formulario.setAttribute('aria-busy', 'true');
    const errorAnterior = formulario
      .closest('dialog, .family-access-form')
      ?.querySelector('[data-error-formulario]');
    if (errorAnterior) errorAnterior.hidden = true;

    try {
      const respuesta = await fetch(formulario.action, {
        method: 'POST',
        body: datos,
        credentials: 'same-origin',
        headers: { Accept: 'application/json' },
      });
      const resultado = await respuesta.json();
      if (!respuesta.ok || !resultado.correcto) {
        mostrarError(formulario, resultado.mensaje || 'No se pudo completar la operación.');
        return;
      }
      // PHP elige la siguiente página. Los formularios también funcionan sin esta mejora.
      window.location.assign(resultado.destino);
    } catch {
      mostrarError(
        formulario,
        'No se pudo contactar con el servidor. Comprueba la conexión y vuelve a intentarlo.',
      );
    } finally {
      pendientes.delete(formulario);
      formulario.removeAttribute('aria-busy');
      botones.forEach((boton) => {
        boton.disabled = false;
      });
    }
  });
}
