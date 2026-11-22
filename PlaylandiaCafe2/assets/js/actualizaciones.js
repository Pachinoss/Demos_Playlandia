import { actualizarCronometros } from './cronometros.js';
import { mostrarError } from './formularios.js';

export function iniciarActualizaciones() {
  document.querySelectorAll('[data-actualizar]').forEach((contenedor) => {
    let esperando = false;
    const intervalo = Number(contenedor.dataset.intervalo) || 15000;
    const actualizar = async () => {
      if (esperando || document.hidden || contenedor.contains(document.activeElement)) return;
      esperando = true;
      try {
        const respuesta = await fetch(contenedor.dataset.actualizar, {
          credentials: 'same-origin',
          headers: { Accept: 'text/html' },
        });
        if (!respuesta.ok) throw new Error('No se pudo actualizar');
        contenedor.innerHTML = await respuesta.text();
        actualizarCronometros();
      } catch {
        mostrarError(
          null,
          'No se han podido actualizar los datos. Recarga la página para comprobar la conexión.',
        );
      } finally {
        esperando = false;
      }
    };
    setInterval(actualizar, intervalo);
    document.addEventListener('datos:actualizados', actualizar);
  });
}
