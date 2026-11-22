export function prepararNinos() {
  document.querySelectorAll('[data-formulario-ninos]').forEach((formulario) => {
    const lista = formulario.querySelector('[data-lista-ninos]');
    const plantilla = formulario.querySelector('[data-plantilla-nino]');
    const anadir = formulario.querySelector('[data-anadir-nino]');
    let siguiente = lista.querySelectorAll('[data-nino]').length;

    const actualizarBotones = () => {
      const fichas = lista.querySelectorAll('[data-nino]');
      anadir.disabled = fichas.length >= 15;
      fichas.forEach((ficha) => {
        ficha.querySelector('[data-quitar-nino]').hidden = fichas.length === 1;
      });
    };

    anadir.addEventListener('click', () => {
      if (lista.querySelectorAll('[data-nino]').length >= 15) return;
      const contenido = plantilla.innerHTML
        .replaceAll('__INDICE__', String(siguiente))
        .replaceAll('__NUMERO__', String(siguiente + 1));
      const temporal = document.createElement('template');
      temporal.innerHTML = contenido;
      lista.append(temporal.content.cloneNode(true));
      document.dispatchEvent(new CustomEvent('ninos:anadido', { detail: lista.lastElementChild }));
      siguiente++;
      actualizarBotones();
      lista.lastElementChild?.querySelector('input:not([type="hidden"])')?.focus();
    });
    lista.addEventListener('click', (evento) => {
      const boton = evento.target.closest('[data-quitar-nino]');
      if (!boton || lista.querySelectorAll('[data-nino]').length <= 1) return;
      boton.closest('[data-nino]').remove();
      actualizarBotones();
    });
    actualizarBotones();
  });
}
