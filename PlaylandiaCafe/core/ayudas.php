<?php
declare(strict_types=1);

function escapar(mixed $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $ruta = ''): string
{
    $base = defined('RUTA_BASE') ? RUTA_BASE : '';
    return $base . '/' . ltrim($ruta, '/');
}

function fecha(?string $valor): string
{
    return $valor ? instanteLocal($valor)->format('d/m/Y') : '—';
}

function hora(?string $valor): string
{
    return $valor ? instanteLocal($valor)->format('H:i') : '—';
}

function instanteLocal(string $valor): DateTimeImmutable
{
    return (new DateTimeImmutable($valor))->setTimezone(
        new DateTimeZone(date_default_timezone_get()),
    );
}

function euros(int $centimos): string
{
    return number_format($centimos / 100, 2, ',', '.') . ' €';
}

function seleccionado(mixed $actual, mixed $opcion): string
{
    return (string) $actual === (string) $opcion ? ' selected' : '';
}

function icono(string $nombre, int $tamano = 18): string
{
    $trazos = [
        'resumen' =>
            '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'familias' =>
            '<circle cx="9" cy="8" r="3"/><path d="M3 21v-3a6 6 0 0 1 12 0v3M16 5a3 3 0 0 1 0 6M21 21v-3a6 6 0 0 0-4-5"/>',
        'reloj' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'mesas' =>
            '<rect x="5" y="9" width="14" height="9" rx="2"/><path d="M7 9V5h10v4M5 12H3v5h2M19 12h2v5h-2M7 18v3M17 18v3"/>',
        'pedidos' =>
            '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2h6v2M9 9h6M9 13h6M9 17h4"/>',
        'cuentas' => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/><path d="M9 8h6M9 12h6M9 16h3"/>',
        'grafico' => '<path d="M3 3v18h18M7 16v-4M12 16V7M17 16v-7"/>',
        'ajustes' =>
            '<circle cx="12" cy="12" r="3"/><path d="m9 3 1 2h4l1-2 3 2-1 2 2 3 2 1v3l-2 1-2 3 1 2-3 2-1-2h-4l-1 2-3-2 1-2-2-3-2-1v-3l2-1 2-3-1-2Z"/>',
        'cafe' =>
            '<path d="M4 8h12v8a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4ZM16 8h2a3 3 0 0 1 0 6h-2M7 2v3M11 2v3"/>',
        'buscar' => '<circle cx="10" cy="10" r="6"/><path d="m15 15 6 6"/>',
        'mas' => '<path d="M12 5v14M5 12h14"/>',
        'cerrar' => '<path d="m6 6 12 12M6 18 18 6"/>',
        'flecha' => '<path d="M5 12h14m-5-5 5 5-5 5"/>',
        'salir' => '<path d="M9 3H4v18h5M9 12h12m-5-5 5 5-5 5"/>',
        'editar' => '<path d="m15 4 5 5M4 20l5-1L21 7l-5-5L4 14Z"/>',
        'descargar' => '<path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/>',
        'escudo' => '<path d="m12 2 8 4v6c0 5-8 10-8 10S4 17 4 12V6Z"/><path d="m8 12 3 3 5-6"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'bien' => '<path d="m5 12 4 4L19 6"/>',
        'sol' =>
            '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4 4l2 2M18 18l2 2M4 20l2-2M18 6l2-2"/>',
    ];
    $dibujo = $trazos[$nombre] ?? $trazos['resumen'];
    return '<svg width="' .
        $tamano .
        '" height="' .
        $tamano .
        '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' .
        $dibujo .
        '</svg>';
}

function componente(string $nombre, array $datos = []): string
{
    return (new Playlandia\Core\Renderizador())->contenido('components/' . $nombre, $datos);
}

function campoCsrf(): string
{
    return '<input type="hidden" name="_token" value="' .
        escapar(Playlandia\Core\Sesion::token()) .
        '">';
}

function campo(
    string $etiqueta,
    string $nombre,
    mixed $valor = '',
    array $atributos = [],
    ?array $opciones = null,
): string {
    return componente('campo', compact('etiqueta', 'nombre', 'valor', 'atributos', 'opciones'));
}

function insignia(string $texto, string $tono = 'green'): string
{
    return '<span class="badge badge-' .
        escapar($tono) .
        '"><span></span>' .
        escapar($texto) .
        '</span>';
}

/** Los atributos proceden de las vistas, nunca directamente de una petición. */
function atributosHtml(array $atributos): string
{
    $resultado = [];
    foreach ($atributos as $nombre => $valor) {
        if ($valor === false || $valor === null) {
            continue;
        }
        $resultado[] = escapar($nombre) . ($valor === true ? '' : '="' . escapar($valor) . '"');
    }
    return implode(' ', $resultado);
}

function vacio(string $titulo, string $descripcion = 'Todo preparado para empezar.'): string
{
    return '<div class="empty">' .
        icono('sol', 30) .
        '<h3>' .
        escapar($titulo) .
        '</h3><p>' .
        escapar($descripcion) .
        '</p></div>';
}

function formularioAccion(
    string $accion,
    array $campos,
    string $texto,
    string $clase = 'small-btn',
    string $simbolo = '',
): string {
    return componente('accion', compact('accion', 'campos', 'texto', 'clase', 'simbolo'));
}

function pictograma(string $nombre): string
{
    return [
        'coffee' => '☕',
        'juice' => '🍊',
        'water' => '💧',
        'cake' => '🍰',
        'croissant' => '🥐',
        'toast' => '🍞',
        'sandwich' => '🥪',
    ][$nombre] ?? '☕';
}

function cronometro(int $segundos): string
{
    $absoluto = abs($segundos);
    return ($segundos < 0 ? '+' : '') .
        str_pad((string) intdiv($absoluto, 60), 2, '0', STR_PAD_LEFT) .
        ':' .
        str_pad((string) ($absoluto % 60), 2, '0', STR_PAD_LEFT);
}
