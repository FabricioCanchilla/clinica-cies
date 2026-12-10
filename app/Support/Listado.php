<?php

namespace App\Support;

use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\AutoFilter;
use OpenSpout\Writer\XLSX\Entity\SheetView;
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
            return self::xlsx($columnas, $filas, $archivo, $titulo, $filtros, $meta);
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

    private static function xlsx(array $columnas, array $filas, string $archivo, string $titulo = 'Listado', array $filtros = [], array $meta = [])
    {
        $ruta = tempnam(sys_get_temp_dir(), 'lst_');
        try {
            self::xlsxConFormato($ruta, $columnas, $filas, $titulo, $filtros, $meta);
        } catch (\Throwable $e) {
            // Si el formato falla por cualquier motivo, se entrega el Excel simple de siempre (los datos no se pierden)
            Log::channel('cies')->warning('Excel con formato no disponible: ' . $e->getMessage());
            $ruta = tempnam(sys_get_temp_dir(), 'lst_');
            $writer = new Writer();
            $writer->openToFile($ruta);
            $writer->addRow(self::fila($columnas));
            foreach ($filas as $fila) {
                $writer->addRow(self::fila(array_map(fn ($c) => $c ?? '', $fila)));
            }
            $writer->close();
        }

        return response()->download($ruta, $archivo . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Excel ordenado y legible: título con la fecha y quién lo generó, filtros aplicados, encabezado verde de la clínica
     * con filtro automático, encabezado fijo al bajar, filas alternadas y ancho de columna según el contenido.
     */
    private static function xlsxConFormato(string $ruta, array $columnas, array $filas, string $titulo, array $filtros, array $meta): void
    {
        $info = [self::lineaGenerado(count($filas))];
        $partes = [];
        if (!empty($filtros['q'])) {
            $partes[] = 'búsqueda «' . $filtros['q'] . '»';
        }
        if (!empty($filtros['desde'])) {
            $partes[] = 'desde ' . $filtros['desde'];
        }
        if (!empty($filtros['hasta'])) {
            $partes[] = 'hasta ' . $filtros['hasta'];
        }
        foreach ($filtros as $k => $v) {
            if (!in_array($k, ['q', 'desde', 'hasta'], true) && is_string($v) && $v !== '') {
                $partes[] = $v;
            }
        }
        if ($partes) {
            $info[] = 'Filtros: ' . implode(', ', $partes);
        }
        foreach ($meta as $m) {
            if (is_string($m) && $m !== '') {
                $info[] = $m;
            }
        }

        $writer = new Writer();
        $writer->openToFile($ruta);
        self::hojaConFormato($writer, $titulo, 'Clínica CIES · ' . $titulo, $info, $columnas, $filas);
        $writer->close();
    }

    /** «Generado el dd/mm/aaaa hh:mm por usuario · N registros» */
    public static function lineaGenerado(?int $registros = null): string
    {
        return 'Generado el ' . now()->format('d/m/Y H:i') . ' por ' . (auth()->user()->USR_USR ?? '—')
            . ($registros !== null ? ' · ' . $registros . ' registros' : '');
    }

    /**
     * Escribe la hoja actual de un Excel con el formato institucional (lo usan todos los Excel del sistema).
     * $filas puede ser un arreglo o un iterable (por ejemplo un cursor de la base). $anchos: ancho fijo por columna (opcional);
     * si no se da, se calcula con el texto más largo de cada columna. Devuelve cuántas filas escribió.
     */
    public static function hojaConFormato(Writer $writer, string $nombreHoja, string $titulo, array $info, array $columnas, iterable $filas, ?array $anchos = null): int
    {
        $nCol = max(1, count($columnas));
        $columnas = array_values($columnas);

        $estTitulo  = new Style(fontBold: true, fontSize: 15, fontColor: '2F5A40');
        $estInfo    = new Style(fontSize: 10, fontColor: '5F6B65');
        $estCab     = new Style(fontBold: true, fontSize: 11, fontColor: 'FFFFFF', backgroundColor: '4C7D5F');
        $estFila    = new Style(fontSize: 11);
        $estFilaAlt = new Style(fontSize: 11, backgroundColor: 'EEF5F0');

        $hoja = $writer->getCurrentSheet();
        $hoja->setName(mb_substr(trim(str_replace(['\\', '/', '?', '*', '[', ']', ':'], ' ', $nombreHoja)) ?: 'Listado', 0, 31));

        // Anchos y vista se fijan antes de escribir la primera fila
        if ($anchos === null) {
            $anchos = array_map(fn ($c) => mb_strlen((string) $c), $columnas);
            if (is_array($filas)) {
                foreach (array_slice($filas, 0, 1000) as $fila) {
                    foreach (array_values((array) $fila) as $c => $v) {
                        if ($c < $nCol) {
                            $anchos[$c] = max($anchos[$c] ?? 0, mb_strlen((string) $v));
                        }
                    }
                }
            }
            $anchos = array_map(fn ($l) => min(55, max(9, $l * 1.15 + 3)), $anchos);
        }
        foreach (array_values($anchos) as $c => $ancho) {
            if ($c < $nCol) {
                $hoja->setColumnWidth((float) $ancho, $c + 1);
            }
        }
        $filaCab = count($info) + 3;   // número de fila (1 = primera) del encabezado
        $hoja->setSheetView(new SheetView(freezeRow: $filaCab + 1));

        $writer->addRow(Row::fromValuesWithStyle([self::celda($titulo)], $estTitulo, 24));
        foreach ($info as $linea) {
            $writer->addRow(Row::fromValuesWithStyle([self::celda((string) $linea)], $estInfo));
        }
        $writer->addRow(Row::fromValues(['']));
        $writer->addRow(Row::fromValuesWithStyle(array_map(fn ($c) => self::celda($c), $columnas), $estCab, 22));

        $n = 0;
        foreach ($filas as $fila) {
            $valores = array_map(fn ($v) => self::celda($v ?? ''), array_values((array) $fila));
            $writer->addRow(Row::fromValuesWithStyle($valores, $n % 2 ? $estFilaAlt : $estFila, 18));
            $n++;
        }

        // Flechas de filtro en el encabezado
        $hoja->setAutoFilter(new AutoFilter(0, $filaCab, $nCol - 1, $filaCab + max(1, $n)));

        return $n;
    }
}
