function cuandoListo(fn) {
  if (document.readyState === 'loading')
    document.addEventListener('DOMContentLoaded', fn, { once: true });
  else fn();
}

export function prepararCalendarios(raiz = document) {
  if (!window.flatpickr) return;
  raiz.querySelectorAll('input[type="date"], input[data-reserva-fecha]').forEach((input) => {
    if (input._flatpickr) return;
    const reserva = input.hasAttribute('data-reserva-fecha');
    const id = input.id;
    const etiqueta = input.labels?.[0]?.textContent.trim() || 'Elige una fecha';
    const instancia = window.flatpickr(input, {
      locale: 'es',
      disableMobile: true,
      allowInput: true,
      dateFormat: reserva ? 'Y-m-d\\TH:i' : 'Y-m-d',
      altInput: true,
      altFormat: reserva ? 'd/m/Y · H:i' : 'd/m/Y',
      enableTime: reserva,
      time_24hr: true,
      minDate: reserva ? 'today' : input.min || undefined,
      maxDate: reserva ? undefined : input.max || undefined,
      monthSelectorType: 'dropdown',
      ariaDateFormat: 'j \\de F \\de Y',
      onReady: (_, __, fp) => {
        fp.altInput.placeholder = reserva ? 'Elige día y hora' : 'Día / mes / año';
        fp.altInput.setAttribute('autocomplete', 'off');
        fp.altInput.setAttribute('aria-label', etiqueta);
      },
    });
    // El label y la validación apuntan al campo visible; el original conserva el nombre para PHP.
    input.id = id + '-valor';
    instancia.altInput.id = id;
    instancia.altInput.required = input.required;
    input.required = false;
  });
}

export function prepararMejoras() {
  cuandoListo(() => prepararCalendarios());
  document.addEventListener('ninos:anadido', (e) => prepararCalendarios(e.detail));
  const total = () => {
    const salida = document.querySelector('[data-total-carta]');
    if (!salida) return;
    let centimos = 0;
    document.querySelectorAll('[data-precio-carta]').forEach((i) => {
      centimos += Number(i.dataset.precioCarta) * Math.max(0, Math.min(30, Number(i.value) || 0));
    });
    salida.textContent =
      'Total: ' +
      new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' }).format(centimos / 100);
  };
  document.addEventListener('input', (e) => {
    if (e.target.matches('[data-precio-carta]')) total();
  });
  prepararEscaner();
}

function prepararEscaner() {
  const boton = document.querySelector('[data-escanear-qr]');
  const dialogo = document.querySelector('[data-dialogo-qr]');
  if (!boton || !dialogo) return;
  let lector;
  let procesando = false;
  const error = dialogo.querySelector('[data-error-qr]');
  const detener = async () => {
    if (lector?.isScanning) await lector.stop();
  };
  const cerrar = async () => {
    await detener();
    lector?.clear();
    lector = null;
    if (dialogo.open) dialogo.close();
  };
  boton.addEventListener('click', () => {
    dialogo.showModal();
    error.textContent = window.isSecureContext
      ? ''
      : 'La cámara necesita HTTPS. Puedes elegir una foto del QR.';
    if (!window.Html5Qrcode || lector) return;
    lector = new window.Html5Qrcode('lector-qr');
  });
  const abrirCodigo = async (texto) => {
    if (procesando) return;
    procesando = true;
    try {
      const destino = new URL(texto, location.href);
      const carta = new URL('profesional/carta', new URL('../../', import.meta.url));
      if (
        destino.origin !== location.origin ||
        destino.pathname !== carta.pathname ||
        !/^[a-f0-9]{48}$/.test(destino.searchParams.get('qr') || '')
      )
        throw new Error();
      await cerrar();
      location.assign(destino.href);
    } catch {
      error.textContent = 'Ese código no corresponde a una mesa de esta página.';
    } finally {
      procesando = false;
    }
  };
  dialogo.querySelector('[data-activar-camara]').addEventListener('click', async (e) => {
    if (!lector || lector.isScanning) return;
    e.target.disabled = true;
    try {
      await lector.start(
        { facingMode: 'environment' },
        { fps: 10, qrbox: { width: 230, height: 230 } },
        abrirCodigo,
        () => {},
      );
      error.textContent = 'Apunta la cámara al QR de tu mesa.';
    } catch {
      error.textContent =
        'No se pudo abrir la cámara. Revisa sus permisos y usa HTTPS, o elige una foto del QR.';
    } finally {
      e.target.disabled = false;
    }
  });
  dialogo.querySelector('[data-foto-qr]').addEventListener('change', async (e) => {
    const foto = e.target.files?.[0];
    if (!foto || !lector) return;
    try {
      await detener();
      const texto = await lector.scanFile(foto, true);
      await abrirCodigo(texto);
    } catch {
      error.textContent =
        'No se encontró un QR legible en la imagen. Prueba con una foto más nítida.';
    } finally {
      e.target.value = '';
    }
  });
  dialogo.querySelector('[data-cerrar-qr]').addEventListener('click', cerrar);
  dialogo.addEventListener('cancel', (e) => {
    e.preventDefault();
    cerrar();
  });
}
