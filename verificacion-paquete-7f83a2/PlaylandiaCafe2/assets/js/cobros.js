const moneda = (centimos) =>
  new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(centimos / 100);

export function prepararCobros() {
  document.querySelectorAll('[data-formulario-cobro]').forEach((formulario) => {
    const modalidad = formulario.querySelector('[data-modalidad-cobro]');
    const partes = formulario.querySelector('[data-partes-cobro]');
    const importe = formulario.querySelector('[data-importe-cobro]');
    const salida = formulario.querySelector('[data-total-cobro]');
    const saldo = Number(formulario.dataset.saldo);

    const actualizar = () => {
      const dividir = modalidad.value === 'partes';
      const personalizado = modalidad.value === 'importe';
      formulario.querySelector('[data-opcion-partes]').hidden = !dividir;
      formulario.querySelector('[data-opcion-importe]').hidden = !personalizado;
      partes.disabled = !dividir;
      importe.disabled = !personalizado;
      importe.required = personalizado;
      let centimos = saldo;
      if (dividir) centimos = Math.ceil(saldo / Math.max(1, Number(partes.value)));
      if (personalizado) centimos = Math.round((Number(importe.value) || 0) * 100);
      salida.textContent = '· ' + moneda(centimos);
    };
    formulario.addEventListener('input', actualizar);
    formulario.addEventListener('change', actualizar);
    actualizar();
  });
}
