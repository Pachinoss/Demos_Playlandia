import QRCode from 'qrcode';

const campo = document.querySelector('[data-origen-qr]');
if (campo) {
  campo.value = localStorage.getItem('playlandia-origen-qr') || location.origin;
  async function generar() {
    let origen;
    try {
      origen = new URL(campo.value);
      if (!['https:', 'http:'].includes(origen.protocol)) throw new Error();
      campo.setCustomValidity('');
    } catch {
      campo.setCustomValidity('Introduce una dirección http o https válida.');
      campo.reportValidity();
      return;
    }
    localStorage.setItem('playlandia-origen-qr', origen.origin);
    for (const canvas of document.querySelectorAll('[data-qr]')) {
      const enlace = canvas.parentElement.querySelector('[data-descargar-qr]');
      await QRCode.toCanvas(canvas, new URL(canvas.dataset.qr, origen.origin).href, {
        width: 320,
        margin: 4,
        errorCorrectionLevel: 'M',
        color: { dark: '#304c40', light: '#ffffff' },
      });
      enlace.href = canvas.toDataURL('image/png');
    }
  }
  campo.addEventListener('change', generar);
  generar();
}
