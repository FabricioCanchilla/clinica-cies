<?php

namespace App\Support;

use Dompdf\Dompdf;
use Illuminate\Http\Request;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;

/**
 * Utilidades comunes para las listas del sistema: filtros (buscador + rango de fechas)
 * y exportación a PDF o Excel con los mismos filtros que se ven en pantalla.
 */
class Listado
{
    /** Lee los filtros de una lista: {pref}_q, {pref}_desde y {pref}_hasta. */
    public static function filtros(Request $request, string $pref): array
    {
        $fecha = fn ($v) => is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : null;
        $q = trim((string) $request->query("{$pref}_q", ''));

        return [
            'q'     => $q !== '' ? mb_substr($q, 0, 60) : null,
            'desde' => $fecha($request->query("{$pref}_desde")),
            'hasta' => $fecha($request->query("{$pref}_hasta")),
        ];
    }

    /**
     * Devuelve la lista como PDF (por defecto) o Excel (?formato=xlsx).
     *
     * @param array<int,string>            $columnas
     * @param array<int,array<int,mixed>>  $filas
     * @param array<int,string>            $meta  líneas de contexto (ej. "Paciente: …")
     */
    public static function exportar(Request $request, string $titulo, array $columnas, array $filas,
                                    string $archivo, array $filtros = [], array $meta = [])
    {
        $archivo .= '_' . now()->format('Ymd_His');

        if ($request->input('formato') === 'xlsx') {
            return self::xlsx($columnas, $filas, $archivo);
        }

        // En PDF van como máximo 1000 filas (el generador no soporta miles); el Excel lleva todas
        $total = count($filas);
        if ($total > 1000) {
            $filas = array_slice($filas, 0, 1000);
            $meta[] = "Se muestran las primeras 1000 filas de {$total}. Para el listado completo usa Excel.";
        }
        @set_time_limit(120);
        @ini_set('memory_limit', '512M');

        $html = view('exportes.lista-pdf', [
            'titulo'     => $titulo,
            'meta'       => $meta,
            'filtros'    => $filtros + ['q' => null, 'desde' => null, 'hasta' => null],
            'columnas'   => $columnas,
            'filas'      => $filas,
            'generadoPor' => auth()->user()->USR_USR ?? '—',
            'generadoEn' => now()->format('d/m/Y H:i'),
        ])->render();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', count($columnas) > 5 ? 'landscape' : 'portrait');
        $dompdf->render();
        $dompdf->getCanvas()->page_text(
            $dompdf->getCanvas()->get_width() - 110, $dompdf->getCanvas()->get_height() - 22,
            'Página {PAGE_NUM} de {PAGE_COUNT}', $dompdf->getFontMetrics()->getFont('DejaVu Sans', 'normal'), 7, [0.4, 0.4, 0.4]
        );

        return response($dompdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"{$archivo}.pdf\"",
        ]);
    }

    /**
     * Protege contra inyección de fórmulas en Excel (CSV/XLSX injection): un texto que empieza con
     * = + - @ se guarda como texto literal en vez de ejecutarse como fórmula al abrir el archivo.
     */
    public static function celda(mixed $valor): mixed
    {
        if (is_string($valor) && $valor !== '' && strpbrk($valor[0], "=+-@\t\r") !== false && !is_numeric($valor)) {
            return "'" . $valor;
        }

        return $valor;
    }

    /** Fila de Excel con todas sus celdas protegidas. */
    public static function fila(array $valores): Row
    {
        return Row::fromValues(array_map(fn ($v) => self::celda($v), $valores));
    }

    private static function xlsx(array $columnas, array $filas, string $archivo)
    {
        $ruta = tempnam(sys_get_temp_dir(), 'lst_');
        $writer = new Writer();
        $writer->openToFile($ruta);
        $writer->addRow(self::fila($columnas));
        foreach ($filas as $fila) {
            $writer->addRow(self::fila(array_map(fn ($c) => $c ?? '', $fila)));
        }
        $writer->close();

        return response()->download($ruta, $archivo . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
