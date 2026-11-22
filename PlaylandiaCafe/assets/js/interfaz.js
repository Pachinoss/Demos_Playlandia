export function prepararInterfaz() {
  const menu = document.querySelector('#menu-lateral');
  const fondo = document.querySelector('[data-fondo-menu]');
  const abrir = document.querySelector('[data-abrir-menu]');
  const cambiarMenu = (visible) => {
    menu?.classList.toggle('open', visible);
    fondo?.classList.toggle('visible', visible);
    abrir?.setAttribute('aria-expanded', String(visible));
  };
  abrir?.addEventListener('click', () => cambiarMenu(true));
  fondo?.addEventListener('click', () => cambiarMenu(false));
  document.querySelector('[data-cerrar-menu]')?.addEventListener('click', () => cambiarMenu(false));
  document.addEventListener('keydown', (evento) => {
    if (evento.key === 'Escape') cambiarMenu(false);
  });

  document.querySelectorAll('dialog[data-modal]').forEach((dialogo) => {
    if (typeof dialogo.showModal === 'function') {
      dialogo.removeAttribute('open');
      dialogo.showModal();
    }
    dialogo.addEventListener('cancel', (evento) => {
      evento.preventDefault();
      window.location.assign(dialogo.dataset.cerrar);
    });
    dialogo.addEventListener('click', (evento) => {
      if (evento.target !== dialogo) return;
      const limites = dialogo.getBoundingClientRect();
      if (
        evento.clientX < limites.left ||
        evento.clientX > limites.right ||
        evento.clientY < limites.top ||
        evento.clientY > limites.bottom
      ) {
        window.location.assign(dialogo.dataset.cerrar);
      }
    });
  });
  document.querySelectorAll('[data-imprimir]').forEach((boton) => {
    boton.addEventListener('click', () => window.print());
  });

  document.querySelectorAll('[data-formulario-entrada]').forEach((formulario) => {
    const familias = formulario.querySelector('[data-familia-entrada]');
    const ninos = formulario.querySelector('[data-nino-entrada]');
    const actualizarNinos = () => {
      ninos.querySelectorAll('option[data-familia]').forEach((opcion) => {
        const corresponde = opcion.dataset.familia === familias.value;
        opcion.hidden = !corresponde;
        opcion.disabled = !corresponde || opcion.hasAttribute('data-ocupado');
      });
      ninos.querySelectorAll('optgroup').forEach((grupo) => {
        grupo.hidden = ![...grupo.querySelectorAll('option')].some((opcion) => !opcion.hidden);
      });
      ninos.value =
        [...ninos.options].find((opcion) => opcion.value && !opcion.disabled)?.value || '';
    };
    familias.addEventListener('change', actualizarNinos);
    actualizarNinos();
  });
}
