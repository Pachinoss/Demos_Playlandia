import { spawnSync } from 'node:child_process';
import { existsSync, readdirSync } from 'node:fs';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';

const raiz = fileURLToPath(new URL('..', import.meta.url));
const php =
  process.env.PHP_BIN || (existsSync('C:/xampp/php/php.exe') ? 'C:/xampp/php/php.exe' : 'php');
function ejecutar(argumentos, silencioso = false) {
  const resultado = spawnSync(php, argumentos, { cwd: raiz, encoding: 'utf8', windowsHide: true });
  if (resultado.error) throw resultado.error;
  if (!silencioso || resultado.status !== 0)
    process.stdout.write(resultado.stdout + resultado.stderr);
  if (resultado.status !== 0) process.exit(resultado.status || 1);
}
function revisar(carpeta) {
  let cantidad = 0;
  for (const archivo of readdirSync(carpeta, { withFileTypes: true })) {
    const ruta = join(carpeta, archivo.name);
    if (archivo.isDirectory()) cantidad += revisar(ruta);
    else if (archivo.name.endsWith('.php')) {
      ejecutar(['-l', ruta], true);
      cantidad++;
    }
  }
  return cantidad;
}
const cantidad = [
  'controllers',
  'models',
  'views',
  'core',
  'services',
  'repositories',
  'config',
  'tests',
  'tools',
].reduce((total, carpeta) => total + revisar(join(raiz, carpeta)), 0);
ejecutar(['-l', 'index.php'], true);
ejecutar(['-l', 'iniciar.php'], true);
ejecutar(['-l', 'enrutador.php'], true);
console.log(`Sintaxis correcta: ${cantidad + 3} archivos PHP.`);
ejecutar(['tests/reglas.php']);
