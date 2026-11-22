import assert from 'node:assert/strict';
import { spawn } from 'node:child_process';
import { existsSync } from 'node:fs';
import { mkdtemp, mkdir, readFile, rm } from 'node:fs/promises';
import { tmpdir } from 'node:os';
import { resolve, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { createServer } from 'node:net';
import { chromium, expect } from '@playwright/test';

// Un servidor propio y almacenamiento temporal: ninguna prueba toca MySQL.
const raiz = fileURLToPath(new URL('..', import.meta.url));
const temporal = await mkdtemp(join(tmpdir(), 'playlandia-navegador-'));
const reserva = createServer();
await new Promise((resuelto) => reserva.listen(0, '127.0.0.1', resuelto));
const puerto = reserva.address().port;
await new Promise((resuelto) => reserva.close(resuelto));
const direccion = `http://127.0.0.1:${puerto}`;
const php =
  process.env.PHP_BIN || (existsSync('C:/xampp/php/php.exe') ? 'C:/xampp/php/php.exe' : 'php');
const servidor = spawn(php, ['-S', `127.0.0.1:${puerto}`, '-t', '.', 'enrutador.php'], {
  cwd: raiz,
  env: {
    ...process.env,
    PLAYLANDIA_MVC_ALMACEN: 'json',
    PLAYLANDIA_MVC_ENTORNO: 'demo',
    PLAYLANDIA_MVC_CARPETA_DATOS: join(temporal, 'data'),
    PLAYLANDIA_MVC_CARPETA_SESIONES: join(temporal, 'sessions'),
  },
  windowsHide: true,
});
let registroServidor = '';
servidor.stderr.on('data', (datos) => {
  registroServidor += datos;
});
const errores = [];
const resultados = join(raiz, 'tests/results/mejoras');
await mkdir(resultados, { recursive: true });
let navegador;
let comprobaciones = 0;
async function visitar(pagina, ruta, codigo = 200) {
  const respuesta = await pagina.goto(direccion + ruta);
  assert.equal(respuesta.status(), codigo, ruta);
  comprobaciones++;
}
async function enviar(pagina, boton, destino) {
  await Promise.all([pagina.waitForNavigation({ waitUntil: 'load' }), boton.click()]);
  assert.equal(new URL(pagina.url()).pathname, destino);
}
async function estado(plan) {
  return JSON.parse(await readFile(join(temporal, 'data', plan + '.json'), 'utf8'));
}
try {
  for (let intento = 0; intento < 60; intento++) {
    try {
      if ((await fetch(direccion + '/salud')).ok) break;
    } catch {}
    await new Promise((resuelto) => setTimeout(resuelto, 100));
  }
  navegador = await chromium.launch({
    headless: true,
    channel: process.env.PLAYWRIGHT_CHANNEL || 'chrome',
  });
  navegador.on('page', (pagina) => pagina.on('pageerror', (error) => errores.push(error.message)));
  const personal = await navegador.newContext();
  const panel = await personal.newPage();
  panel.on('pageerror', (error) => errores.push(error.message));
  await visitar(panel, '/');
  for (const recurso of [
    ['/assets/css/aplicacion.css', 'text/css'],
    ['/assets/js/aplicacion.js', 'application/javascript'],
    ['/assets/images/cafe.jpg', 'image/jpeg'],
    ['/assets/images/jirafa.svg', 'image/svg+xml'],
  ]) {
    const respuesta = await personal.request.get(direccion + recurso[0]);
    assert.equal(respuesta.status(), 200, recurso[0]);
    assert.ok(respuesta.headers()['content-type'].startsWith(recurso[1]));
    comprobaciones++;
  }
  await expect(panel.getByRole('link', { name: 'Entrar a demo Básica' })).toHaveAttribute(
    'href',
    '/basico',
  );
  await expect(panel.getByRole('link', { name: 'Entrar a demo Profesional' })).toHaveAttribute(
    'href',
    '/profesional',
  );
  await panel.screenshot({ path: join(resultados, 'inicio.png'), fullPage: true });
  for (const plan of ['basico', 'profesional']) {
    const rutas = ['', '/familias', '/sesiones', '/historial', '/administracion', '/familia'];
    if (plan === 'profesional')
      rutas.push('/mesas', '/pedidos', '/productos', '/cuentas', '/estadisticas');
    for (const ruta of rutas) await visitar(panel, '/' + plan + ruta);
    for (const ruta of ['/familias?nueva=1', '/sesiones?entrada=1', '/administracion?nueva=1']) {
      await visitar(panel, '/' + plan + ruta);
      await expect(panel.locator('dialog')).toBeVisible();
      assert.equal(
        await panel.locator('dialog form').count(),
        1,
        'Formulario dentro de la ventana',
      );
    }
    const contextoFamilia = await navegador.newContext();
    const familia = await contextoFamilia.newPage();
    familia.on('pageerror', (error) => errores.push(error.message));
    await visitar(familia, '/' + plan + '/familia?registro=1');
    await familia.getByLabel('Nombre de la familia', { exact: true }).fill('Familia Navegador');
    await familia.getByLabel('Adulto responsable', { exact: true }).fill('Adulto Navegador');
    await familia.getByLabel('Teléfono de contacto').fill('600111222');
    await familia.getByLabel('Correo electrónico').fill('familia@example.test');
    await familia.getByLabel('Contraseña', { exact: true }).fill('ClaveNavegador123');
    await familia.getByLabel('Nombre del niño/a 1', { exact: true }).fill('Peque Navegador');
    await familia.getByLabel('Fecha de nacimiento del niño/a 1', { exact: true }).click();
    await expect(familia.locator('.flatpickr-calendar.open')).toBeVisible();
    await familia.screenshot({ path: join(resultados, plan + '-calendario.png'), fullPage: true });
    await familia
      .getByLabel('Fecha de nacimiento del niño/a 1', { exact: true })
      .fill('01/01/2020');
    await familia.getByLabel('Fecha de nacimiento del niño/a 1', { exact: true }).press('Tab');
    await familia.getByRole('button', { name: 'Añadir niño' }).click();
    await familia.getByLabel('Nombre del niño/a 2', { exact: true }).fill('Hermano Navegador');
    await familia
      .getByLabel('Fecha de nacimiento del niño/a 2', { exact: true })
      .fill('02/02/2022');
    await familia.getByLabel('Fecha de nacimiento del niño/a 2', { exact: true }).press('Tab');
    await enviar(
      familia,
      familia.getByRole('button', { name: 'Crear cuenta de familia' }),
      '/' + plan + '/familia',
    );
    await expect(familia.getByRole('heading', { name: 'Familia Navegador' })).toBeVisible();
    await expect(familia.getByText('Sin sesión activa', { exact: true })).toHaveCount(2);
    await expect(familia.getByText('Familia López', { exact: true })).toHaveCount(0);
    await visitar(panel, '/' + plan + '/familias?buscar=Navegador');
    await expect(panel.getByText('Registrada por la familia')).toBeVisible();
    let datos = await estado(plan);
    const ficha = datos.familias.find((fila) => fila.nombre === 'Familia Navegador');
    await visitar(panel, '/' + plan + '/familias?editar=' + ficha.id);
    await panel.getByLabel('Teléfono de contacto').fill('600111333');
    await enviar(
      panel,
      panel.getByRole('button', { name: 'Guardar familia' }),
      '/' + plan + '/familias',
    );
    await visitar(panel, '/' + plan + '/sesiones?entrada=1');
    await panel.getByLabel('Familia', { exact: true }).selectOption(ficha.id);
    await panel.getByLabel('Niño/a', { exact: true }).selectOption(ficha.ninos[0].id);
    await enviar(
      panel,
      panel.getByRole('button', { name: 'Registrar entrada', exact: true }),
      '/' + plan + '/sesiones',
    );
    await familia.reload();
    await expect(familia.getByText('Entrada registrada', { exact: true })).toBeVisible();
    await expect(familia.getByText('Salida prevista', { exact: true }).first()).toBeVisible();
    const finAntes = await familia.locator('[data-cuenta-familiar]').getAttribute('data-fin');
    await familia.reload();
    await expect(familia.locator('[data-cuenta-familiar]')).toHaveAttribute('data-fin', finAntes);
    const segundosRestantes = await familia
      .locator('[data-cuenta-familiar]')
      .evaluate((elemento) => (new Date(elemento.dataset.fin).getTime() - Date.now()) / 1000);
    assert.ok(
      segundosRestantes > 3500 && segundosRestantes <= 3600,
      'Recargar no reinicia ni altera la hora de salida',
    );
    await familia.getByRole('button', { name: 'Solicitar 15 minutos más' }).click();
    await expect(familia.getByRole('button', { name: 'Solicitud pendiente' })).toBeDisabled();
    await expect(panel.locator('[data-lista-avisos]')).toContainText('solicita 15 minutos más', {
      timeout: 4000,
    });
    await expect(panel.getByRole('button', { name: 'Aprobar +15 min' })).toBeVisible({
      timeout: 4000,
    });
    await panel.getByRole('button', { name: 'Aprobar +15 min' }).click();
    await expect(panel.getByRole('button', { name: 'Aprobar +15 min' })).toHaveCount(0);
    // Verificación de la actualización automática del portal, sin recargar.
    await expect(familia.getByText('Aprobada', { exact: true })).toBeVisible({ timeout: 16000 });
    datos = await estado(plan);
    const sesion = datos.sesiones.find((fila) => fila.nino_id === ficha.ninos[0].id);
    assert.equal(sesion.minutos, 75);
    await familia.reload();
    const finAmpliado = await familia.locator('[data-cuenta-familiar]').getAttribute('data-fin');
    assert.equal(
      new Date(finAmpliado) - new Date(finAntes),
      15 * 60 * 1000,
      'La ampliación aprobada persiste al recargar',
    );
    await panel
      .locator(`[data-sesion="${sesion.id}"]`)
      .getByRole('button', { name: 'Salida', exact: true })
      .click();
    await expect(panel.locator(`[data-sesion="${sesion.id}"]`)).toHaveCount(0);
    await familia.reload();
    await expect(familia.getByRole('cell', { name: 'Peque Navegador', exact: true })).toBeVisible();
    await familia.screenshot({ path: join(resultados, plan + '-familia.png'), fullPage: true });
    if (plan === 'profesional') {
      await visitar(panel, '/profesional/productos?nuevo=1');
      await panel.getByLabel('Nombre del producto').fill('Producto Navegador');
      await panel.getByLabel('Categoría', { exact: true }).fill('Dulces');
      await panel.getByLabel('Precio (€)', { exact: true }).fill('2.35');
      await enviar(
        panel,
        panel.getByRole('button', { name: 'Guardar producto' }),
        '/profesional/productos',
      );
      datos = await estado(plan);
      const productoNuevo = datos.productos.find((fila) => fila.nombre === 'Producto Navegador');
      assert.equal(productoNuevo.precio, 235);
      await visitar(panel, '/profesional/productos?editar=' + productoNuevo.id);
      await panel.getByLabel('Disponible para pedir').uncheck();
      await enviar(
        panel,
        panel.getByRole('button', { name: 'Guardar producto' }),
        '/profesional/productos',
      );
      await expect(
        panel
          .locator('tbody tr')
          .filter({ hasText: 'Producto Navegador' })
          .getByText('No disponible'),
      ).toBeVisible();
      datos = await estado(plan);
      const mesa = datos.mesas.find((fila) => !fila.familia_id);
      await visitar(panel, '/profesional/mesas?asignar=' + mesa.id);
      await panel.getByLabel('Familia', { exact: true }).selectOption(ficha.id);
      await enviar(
        panel,
        panel.getByRole('button', { name: 'Asignar mesa' }),
        '/profesional/mesas',
      );
      await visitar(panel, '/profesional/pedidos?nuevo=1&mesa=' + mesa.id);
      await expect(panel.locator(`[name="cantidades[${productoNuevo.id}]"]`)).toHaveCount(0);
      const producto = datos.productos.find((fila) => fila.activo);
      await panel.locator(`[name="cantidades[${producto.id}]"]`).fill('2');
      await enviar(panel, panel.locator('dialog button[type=submit]'), '/profesional/pedidos');
      datos = await estado(plan);
      const pedido = datos.pedidos.at(-1);
      for (let i = 0; i < 3; i++) {
        await panel.locator(`form:has(input[value="${pedido.id}"]) button[type=submit]`).click();
        await panel.waitForLoadState('networkidle');
      }
      await visitar(panel, '/profesional/cuentas?familia=' + ficha.id);
      await panel.getByLabel('Cómo cobrar').selectOption('partes');
      await panel.getByLabel('Partes pendientes de cobrar').fill('2');
      await panel.locator('dialog button[type=submit]').click();
      await expect(panel.getByLabel('Partes pendientes de cobrar')).toHaveValue('1');
      await panel.locator('dialog button[type=submit]').click();
      await expect(panel.locator('dialog [data-formulario-cobro]')).toHaveCount(0);
      await visitar(panel, '/profesional/mesas');
      assert.equal(
        (await estado(plan)).mesas.find((m) => m.id === mesa.id).familia_id,
        null,
        'Cobrar libera automáticamente la mesa',
      );
      await expect(
        panel.locator('.table-card').filter({ hasText: 'Familia Navegador' }),
      ).toHaveCount(0);
      await visitar(panel, '/profesional/cuentas?estado=cobros');
      await panel
        .locator('tbody tr')
        .filter({ hasText: 'Familia Navegador' })
        .first()
        .getByRole('link', { name: 'Ver' })
        .click();
      await expect(panel.getByRole('button', { name: 'Imprimir' })).toBeVisible();
    } else {
      for (const modulo of ['mesas', 'pedidos', 'productos', 'cuentas', 'estadisticas'])
        await visitar(panel, '/basico/' + modulo, 404);
    }
    const csv = await personal.request.get(direccion + '/' + plan + '/historial?exportar=1');
    assert.equal(csv.status(), 200);
    assert.match(csv.headers()['content-type'], /text\/csv/);
    assert.match(await csv.text(), /Peque Navegador/);
    const sinToken = await personal.request.post(direccion + '/' + plan + '/sesiones/salida', {
      form: { id: sesion.id },
      headers: { Accept: 'application/json' },
    });
    assert.equal(sinToken.status(), 403);
    await visitar(panel, '/' + plan + '/administracion?nueva=1');
    await panel.getByLabel('Nombre', { exact: true }).fill('Persona Navegador');
    await panel.getByLabel('Correo', { exact: true }).fill('persona@example.test');
    await enviar(
      panel,
      panel.getByRole('button', { name: 'Guardar cambios' }),
      '/' + plan + '/administracion',
    );
    await expect(panel.getByRole('cell', { name: 'Persona Navegador', exact: true })).toBeVisible();
    await panel.locator('summary.profile').click();
    await enviar(panel, panel.getByRole('button', { name: 'Empleado', exact: true }), '/' + plan);
    await visitar(panel, '/' + plan + '/administracion', 403);
    if (plan === 'profesional') {
      await visitar(panel, '/profesional/productos', 403);
      await visitar(panel, '/profesional/estadisticas', 403);
    }
    await visitar(panel, '/' + plan);
    await panel.locator('summary.profile').click();
    await enviar(
      panel,
      panel.getByRole('button', { name: 'Responsable', exact: true }),
      '/' + plan,
    );
    await visitar(panel, '/' + plan);
    await expect(panel.locator('[data-actualizar]')).toHaveAttribute('data-intervalo', '15000');
    const fragmento = await personal.request.get(direccion + '/' + plan + '?fragmento=1');
    assert.equal(fragmento.status(), 200);
    assert.match(await fragmento.text(), /Pequeñas aventuras/);
    await panel.screenshot({ path: join(resultados, plan + '-escritorio.png'), fullPage: true });
    await panel.setViewportSize({ width: 390, height: 844 });
    await panel.getByRole('button', { name: 'Abrir menú' }).click();
    await expect(panel.getByRole('link', { name: 'Sesiones infantiles' })).toBeVisible();
    await panel.getByRole('button', { name: 'Cerrar menú' }).click();
    await expect(panel.locator('#menu-lateral')).not.toHaveClass(/open/);
    await panel.waitForFunction(
      () => document.querySelector('#menu-lateral').getBoundingClientRect().right <= 1,
    );
    assert.ok(
      await panel.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth + 1),
      'Sin desbordamiento móvil',
    );
    await panel.screenshot({ path: join(resultados, plan + '-movil.png'), fullPage: true });
    await panel.setViewportSize({ width: 1280, height: 900 });
    await contextoFamilia.close();
    comprobaciones += 15;
  }
  // Reservas desde Básico, QR reales y pedidos de invitados con avisos sin recarga.
  await visitar(panel, '/basico/reserva');
  await panel.getByLabel('Nombre de contacto').fill('Cumple Navegador');
  await panel.getByLabel('Teléfono', { exact: true }).fill('600123456');
  const dia = new Date(Date.now() + 3 * 86400000).toISOString().slice(0, 10);
  await panel
    .locator('[name=inicio]')
    .evaluate((i, v) => i._flatpickr.setDate(v, true), dia + 'T16:00');
  await panel
    .locator('[name=fin]')
    .evaluate((i, v) => i._flatpickr.setDate(v, true), dia + 'T18:00');
  await enviar(
    panel,
    panel.getByRole('button', { name: 'Solicitar reserva del local' }),
    '/basico/reserva',
  );
  await visitar(panel, '/basico/reservas');
  await expect(panel.getByRole('heading', { name: 'Cumple Navegador' })).toBeVisible();
  await panel.getByRole('button', { name: 'Confirmar', exact: true }).click();
  await expect(panel.getByText('Confirmada', { exact: true })).toBeVisible();
  await visitar(panel, '/profesional/administracion');
  await panel.getByLabel('Sonido del aviso').selectOption('confirmation_002.ogg');
  await panel.screenshot({ path: join(resultados, 'administracion-sonidos.png'), fullPage: true });
  await enviar(
    panel,
    panel.getByRole('button', { name: 'Guardar sonido', exact: true }),
    '/profesional/administracion',
  );
  assert.equal((await estado('profesional')).sonido_notificacion, 'confirmation_002.ogg');
  const audioRespuesta = await personal.request.get(
    direccion + '/public/sonidos/kenney/Audio/confirmation_002.ogg',
  );
  assert.equal(audioRespuesta.status(), 200);
  assert.match(audioRespuesta.headers()['content-type'], /audio\/ogg/);
  await visitar(panel, '/profesional/mesas');
  await panel.getByLabel('Número de mesa', { exact: true }).fill('88');
  await enviar(
    panel,
    panel.getByRole('button', { name: 'Añadir mesa y generar QR' }),
    '/profesional/mesas',
  );
  const tarjetaQr = panel
    .locator('.table-card')
    .filter({ has: panel.getByRole('heading', { name: 'Mesa 88', exact: true }) });
  await tarjetaQr.locator('summary').click();
  await expect(tarjetaQr.locator('[data-descargar-qr]')).toHaveAttribute(
    'href',
    /^data:image\/png;base64,/,
  );
  const imagenQr = Buffer.from(
    (await tarjetaQr.locator('[data-descargar-qr]').getAttribute('href')).split(',')[1],
    'base64',
  );
  await panel.screenshot({ path: join(resultados, 'mesas-qr.png'), fullPage: true });
  // Se decodifica el PNG generado, para verificar que contiene una URL utilizable.
  const urlQr = await tarjetaQr.locator('canvas').evaluate(async (canvas) => {
    const blob = await new Promise((resolve) => canvas.toBlob(resolve));
    const div = document.createElement('div');
    div.id = 'decodificar-prueba';
    document.body.append(div);
    const lector = new Html5Qrcode(div.id);
    try {
      return await lector.scanFile(new File([blob], 'qr.png', { type: 'image/png' }), false);
    } finally {
      lector.clear();
      div.remove();
    }
  });
  assert.match(urlQr, /\/profesional\/carta\?qr=[a-f0-9]{48}$/);
  await panel.evaluate(() => {
    window.sonidosPrueba = [];
    HTMLMediaElement.prototype.play = async function () {
      window.sonidosPrueba.push(this.src);
    };
  });
  await panel.getByRole('button', { name: /Activar sonido|Sonido activado/ }).click();
  const invitadoContexto = await navegador.newContext();
  const invitado = await invitadoContexto.newPage();
  await invitado.goto(urlQr);
  await expect(invitado.getByRole('link', { name: 'Continuar sin registro' })).toBeVisible();
  await expect(invitado.getByRole('link', { name: 'Registrar mi familia' })).toBeVisible();
  await invitado.setViewportSize({ width: 390, height: 844 });
  await invitado.screenshot({ path: join(resultados, 'carta-qr-movil.png'), fullPage: true });
  assert.ok(
    await invitado.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1),
    'Carta sin desbordamiento móvil',
  );
  await invitado.getByRole('button', { name: 'Escanear QR de mi mesa' }).click();
  await expect(invitado.getByRole('heading', { name: 'Escanea el QR de tu mesa' })).toBeVisible();
  await Promise.all([
    invitado.waitForNavigation({ waitUntil: 'load' }),
    invitado
      .locator('[data-foto-qr]')
      .setInputFiles({ name: 'mesa.png', mimeType: 'image/png', buffer: imagenQr }),
  ]);
  await expect(invitado.getByRole('heading', { name: 'La carta · Mesa 88' })).toBeVisible();
  await invitado.getByRole('button', { name: 'Escanear QR de mi mesa' }).click();
  await invitado.getByRole('button', { name: 'Cerrar escáner' }).click();
  const productoQr = (await estado('profesional')).productos.find((p) => p.activo);
  await invitado.locator(`[name="cantidades[${productoQr.id}]"]`).fill('2');
  await enviar(
    invitado,
    invitado.getByRole('button', { name: 'Enviar pedido a mi mesa' }),
    '/profesional/carta',
  );
  await expect(invitado.getByText('Pedido enviado a la mesa 88.', { exact: false })).toBeVisible();
  await expect(panel.locator('[data-lista-avisos]')).toContainText('Nuevo pedido de cafetería', {
    timeout: 4000,
  });
  await expect
    .poll(() => panel.evaluate(() => window.sonidosPrueba.length), { timeout: 4000 })
    .toBe(2);
  assert.ok(
    (await panel.evaluate(() => window.sonidosPrueba.at(-1))).endsWith('confirmation_002.ogg'),
  );
  const pedidoQr = (await estado('profesional')).pedidos.at(-1);
  const estadoQr = await estado('profesional');
  assert.equal(pedidoQr.mesa_id, estadoQr.mesas.find((m) => m.numero === 88).id);
  assert.equal(pedidoQr.lineas[0].precio, productoQr.precio);
  assert.equal(pedidoQr.lineas[0].cantidad, 2);
  await visitar(panel, '/profesional/mesas');
  const tarjetaOcupada = panel
    .locator('.table-card')
    .filter({ has: panel.getByRole('heading', { name: 'Mesa 88', exact: true }) });
  await tarjetaOcupada.locator('summary').click();
  await tarjetaOcupada.getByRole('button', { name: 'Quitar mesa' }).click();
  await expect(panel.locator('#aviso-operacion')).toContainText('Libera la mesa');
  const retirar = panel
    .locator('.table-card')
    .filter({ has: panel.getByRole('heading', { name: 'Mesa 10', exact: true }) });
  await retirar.locator('summary').click();
  const enlaceRetirado = await retirar
    .getByRole('link', { name: 'Abrir carta de esta mesa' })
    .getAttribute('href');
  await enviar(panel, retirar.getByRole('button', { name: 'Quitar mesa' }), '/profesional/mesas');
  await visitar(invitado, enlaceRetirado, 404);
  await visitar(panel, '/basico/carta?qr=invalid', 404);
  await invitadoContexto.close();
  comprobaciones += 18;
  // Formularios PHP tradicionales sin JavaScript.
  const sinJs = await navegador.newContext({ javaScriptEnabled: false });
  const paginaSinJs = await sinJs.newPage();
  await visitar(paginaSinJs, '/basico/familia');
  await paginaSinJs.getByLabel('Correo electrónico').fill('familia@example.test');
  await paginaSinJs.getByLabel('Contraseña', { exact: true }).fill('ClaveNavegador123');
  await enviar(
    paginaSinJs,
    paginaSinJs.getByRole('button', { name: 'Entrar a mi familia' }),
    '/basico/familia',
  );
  await expect(paginaSinJs.getByRole('heading', { name: 'Familia Navegador' })).toBeVisible();
  for (const privado of [
    '/config/local.php',
    '/data/basico.json',
    '/iniciar.php',
    '/controllers/ControladorFamilias.php',
    '/models/Estado.php',
    '/views/inicio.php',
    '/core/Aplicacion.php',
    '/services/AccesoFamilias.php',
    '/repositories/RepositorioMysql.php',
    '/storage/sessions/',
    '/tools/demo.php',
    '/resources/css/aplicacion.css',
    '/.git/config',
  ])
    await visitar(panel, privado, 403);
  assert.deepEqual(errores, [], 'Sin errores JavaScript');
  assert.doesNotMatch(
    registroServidor,
    /PHP (?:Warning|Fatal|Parse)|Playlandia MVC:/,
    'Sin errores del servidor',
  );
  console.log(
    `Correcto: ${comprobaciones} rutas y comprobaciones de navegador; ambos planes, portal familiar, pedidos, cobros, móvil y formularios sin JavaScript.`,
  );
} finally {
  await navegador?.close();
  servidor.kill();
  await new Promise((resuelto) =>
    servidor.exitCode !== null ? resuelto() : servidor.once('exit', resuelto),
  );
  assert.ok(
    resolve(temporal).startsWith(resolve(tmpdir())),
    'Limpieza limitada al directorio temporal',
  );
  await rm(temporal, { recursive: true, force: true });
}
