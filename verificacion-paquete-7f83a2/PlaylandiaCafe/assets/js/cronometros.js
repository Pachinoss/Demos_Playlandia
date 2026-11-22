function formato(segundos) {
  const absoluto = Math.abs(segundos);
  return `${String(Math.floor(absoluto / 60)).padStart(2, '0')}:${String(absoluto % 60).padStart(2, '0')}`;
}

export function actualizarCronometros() {
  const ahora = Date.now();
  document.querySelectorAll('[data-fin]').forEach((elemento) => {
    const segundos = Math.ceil((new Date(elemento.dataset.fin).getTime() - ahora) / 1000);
    if (!Number.isFinite(segundos)) return;
    const tono = segundos <= 0 ? 'red' : segundos <= 300 ? 'orange' : 'green';
    if (elemento.hasAttribute('data-cronometro')) {
      elemento.classList.remove('timer-red', 'timer-orange', 'timer-green');
      elemento.classList.add(`timer-${tono}`);
      elemento.querySelector('[data-valor-tiempo]').textContent =
        (segundos < 0 ? '+' : '') + formato(segundos);
    }
    if (elemento.hasAttribute('data-cuenta-familiar')) {
      elemento.classList.toggle('family-time-warning', segundos <= 300);
      elemento.querySelector('[data-valor-tiempo]').textContent =
        (segundos <= 0 ? 'Tiempo excedido: ' : 'Quedan ') + formato(segundos);
    }
    if (elemento.hasAttribute('data-estado-tiempo') && elemento.dataset.tono !== tono) {
      elemento.classList.remove('badge-red', 'badge-orange', 'badge-green');
      elemento.classList.add(`badge-${tono}`);
      elemento.dataset.tono = tono;
      const texto =
        segundos <= 0 ? 'Tiempo excedido' : segundos <= 300 ? 'Últimos minutos' : 'Jugando';
      elemento.replaceChildren(document.createElement('span'), document.createTextNode(texto));
    }
  });
}

export function iniciarCronometros() {
  actualizarCronometros();
  setInterval(actualizarCronometros, 1000);
}
