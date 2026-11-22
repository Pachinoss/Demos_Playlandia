import { chromium, expect } from '@playwright/test';
import { mkdir } from 'node:fs/promises';
import assert from 'node:assert/strict';
import { fileURLToPath } from 'node:url';

function luminancia(hex) {
  const rgb = hex.match(/[a-f0-9]{2}/gi).map((canal) => {
    const valor = parseInt(canal, 16) / 255;
    return valor <= 0.04045 ? valor / 12.92 : ((valor + 0.055) / 1.055) ** 2.4;
  });
  return rgb[0] * 0.2126 + rgb[1] * 0.7152 + rgb[2] * 0.0722;
}
for (const [nombre, texto, fondo, minimo] of [
  ['texto principal', '#1c3044', '#f4f7fa', 4.5],
  ['texto secundario', '#53677a', '#f4f7fa', 4.5],
  ['botón principal', '#ffffff', '#006c67', 4.5],
  ['navegación activa', '#ffffff', '#1c3044', 4.5],
  ['título turquesa', '#006c67', '#ffffff', 4.5],
  ['aviso de tiempo', '#785316', '#fff0c7', 4.5],
  ['tiempo excedido', '#a13d32', '#f9e3df', 4.5],
]) {
  const valores = [luminancia(texto), luminancia(fondo)].sort((a, b) => b - a);
  const contraste = (valores[0] + 0.05) / (valores[1] + 0.05);
  assert.ok(contraste >= minimo, `Contraste de ${nombre}: ${contraste.toFixed(2)}:1`);
}

// Revisión visual y de navegación contra la demo local; no crea ni edita fichas.
const base = process.env.PLAYLANDIA_URL || 'http://127.0.0.1:8086';
const carpeta = new URL('../tests/results/diseno/', import.meta.url);
await mkdir(carpeta, { recursive: true });
const navegador = await chromium.launch({ channel: 'chrome', headless: true });
const errores = [];
let comprobaciones = 0;
try {
  const pagina = await navegador.newPage();
  pagina.on('pageerror', (e) => errores.push(e.message));
  for (const ancho of [320, 390, 820, 1440]) {
    await pagina.setViewportSize({ width: ancho, height: 960 });
    for (const [nombre, ruta] of [
      ['inicio', '/'],
      ['basico', '/basico'],
      ['profesional', '/profesional'],
      ['familia', '/profesional/familia'],
      ['registro', '/basico/familia?registro=1'],
      ['sesiones', '/profesional/sesiones'],
      ['mesas', '/profesional/mesas'],
      ['reserva', '/basico/reserva'],
      ['familias', '/profesional/familias'],
      ['historial', '/profesional/historial'],
      ['pedidos', '/profesional/pedidos'],
      ['cuentas', '/profesional/cuentas'],
      ['productos', '/profesional/productos'],
      ['estadisticas', '/profesional/estadisticas'],
      ['equipo', '/profesional/administracion'],
      ['reservas', '/profesional/reservas'],
    ]) {
      const respuesta = await pagina.goto(base + ruta);
      assert.equal(respuesta.status(), 200, ruta);
      await pagina.evaluate(() => document.fonts.ready);
      await pagina.locator('img').evaluateAll(async (imgs) => {
        await Promise.all(
          imgs.map(async (i) => {
            i.loading = 'eager';
            await i.decode().catch(() => {});
          }),
        );
      });
      assert.ok(
        await pagina.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1),
        `${nombre}: sin desbordamiento a ${ancho}px`,
      );
      const rotas = await pagina
        .locator('img')
        .evaluateAll((imgs) =>
          imgs.filter((i) => !i.complete || i.naturalWidth === 0).map((i) => i.src),
        );
      assert.deepEqual(rotas, [], `${nombre}: imágenes disponibles`);
      if (nombre === 'profesional' && ancho <= 820) {
        await pagina.getByRole('button', { name: 'Abrir menú' }).click();
        await expect(pagina.getByRole('link', { name: 'Sesiones infantiles' })).toBeVisible();
        await pagina.getByRole('button', { name: 'Cerrar menú' }).click();
        await expect(pagina.locator('#menu-lateral')).not.toHaveClass(/open/);
      }
      if (
        (ancho === 390 || ancho === 1440) &&
        ['inicio', 'profesional', 'familia', 'sesiones'].includes(nombre)
      ) {
        await pagina.screenshot({
          path: fileURLToPath(new URL(`${nombre}-${ancho}.png`, carpeta)),
          fullPage: true,
        });
      }
      comprobaciones++;
    }
  }
  await pagina.goto(base);
  await pagina.keyboard.press('Tab');
  await expect(pagina.getByRole('link', { name: 'Saltar al contenido' })).toBeFocused();
  await pagina.keyboard.press('Enter');
  assert.equal(new URL(pagina.url()).hash, '#contenido');
  assert.deepEqual(errores, [], 'Sin errores JavaScript');
  console.log(
    `Diseño verificado: ${comprobaciones} pantallas, 320/390/820/1440 px, imágenes, menú móvil, acceso por teclado y 7 combinaciones de contraste.`,
  );
} finally {
  await navegador.close();
}
