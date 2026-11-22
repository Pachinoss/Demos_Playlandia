<?php
declare(strict_types=1);
namespace Playlandia\Core;

final class DescargaCsv
{
    public static function enviar(string $nombre, array $cabecera, array $filas): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $nombre . '"');
        $salida = fopen('php://output', 'wb');
        fwrite($salida, "\xEF\xBB\xBF");
        foreach ([$cabecera, ...$filas] as $fila) {
            // Evita que datos introducidos por usuarios se interpreten como fórmulas al abrir el CSV.
            $fila = array_map(
                fn($valor): string => preg_match('/^[=+@\-]/', (string) $valor)
                    ? "'" . $valor
                    : (string) $valor,
                $fila,
            );
            fputcsv($salida, $fila, ';', '"', '');
        }
        fclose($salida);
    }
}
