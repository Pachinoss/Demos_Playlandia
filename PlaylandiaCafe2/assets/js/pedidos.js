const moneda = (centimos) =>
  new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(centimos / 100);

export function prepararPedidos() {
  document.querySelectorAll('[data-formulario-pedido]').forEach((formulario) => {
    const total = formulario.querySelector('[data-total-pedido]');
    const actualizarTotal = () => {
      let centimos = 0;
      formulario.querySelectorAll('input[data-precio]').forEach((entrada) => {
        const cantidad = Number(entrada.value) || 0;
        centimos += cantidad * Number(entrada.dataset.precio);
        entrada.closest('[data-producto]').classList.toggle('in-cart', cantidad > 0);
      });
      total.textContent = moneda(centimos);
    };
    formulario.addEventListener('click', (evento) => {
      const botonCantidad = evento.target.closest('[data-cantidad]');
      if (botonCantidad) {
        const entrada = botonCantidad.closest('[data-producto]').querySelector('input');
        entrada.value = String(
          Math.max(0, Math.min(30, Number(entrada.value) + Number(botonCantidad.dataset.cantidad))),
        );
        actualizarTotal();
      }
      const botonCategoria = evento.target.closest('[data-categoria]');
      if (botonCategoria) {
        formulario
          .querySelectorAll('[data-categoria]')
          .forEach((boton) => boton.classList.toggle('selected', boton === botonCategoria));
        formulario.querySelectorAll('[data-categoria-producto]').forEach((producto) => {
          producto.hidden =
            botonCategoria.dataset.categoria !== '' &&
            producto.dataset.categoriaProducto !== botonCategoria.dataset.categoria;
        });
      }
    });
    formulario.addEventListener('input', actualizarTotal);
    actualizarTotal();
  });
}
