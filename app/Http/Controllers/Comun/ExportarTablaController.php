<?php

namespace App\Http\Controllers\Comun;

use App\Http\Controllers\Controller;
use App\Services\Auditoria;
use App\Support\Listado;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Exporta a PDF o Excel cualquier tabla del sistema tal como el usuario la tiene filtrada en pantalla.
 * El navegador envía el título, las columnas y las filas visibles; aquí solo se les da formato.
 */
class ExportarTablaController extends Controller
{
    public function generar(Request $request)
    {
        $request->validate([
            'formato' => ['required', 'in:pdf,xlsx'],
            'datos'   => ['required', 'string', 'max:6000000'],
        ]);

        $d = json_decode($request->input('datos'), true);
        abort_unless(is_array($d) && is_array($d['columnas'] ?? null) && is_array($d['filas'] ?? null), 422);
        abort_if(count($d['columnas']) < 1 || count($d['columnas']) > 30 || count($d['filas']) > 5000, 422);

        $texto = fn ($v) => mb_substr(trim((string) (is_scalar($v) ? $v : '')), 0, 500);
        $columnas = array_map($texto, array_values($d['columnas']));
        $filas = array_map(
            fn ($fila) => array_map($texto, array_slice(array_values(is_array($fila) ? $fila : []), 0, count($columnas))),
            array_values($d['filas'])
        );

        $titulo = mb_substr($texto($d['titulo'] ?? '') ?: 'Listado', 0, 120);
        $filtro = $texto($d['filtro'] ?? '');

        try {
            Auditoria::registrar('Exportar lista', 'Baja', 'DOM03', 'LISTA', Str::limit(Str::slug($titulo), 20, ''),
                "Exportó «{$titulo}» en " . ($request->input('formato') === 'xlsx' ? 'Excel' : 'PDF') . ' (' . count($filas) . ' filas)');
        } catch (\Throwable $e) {
            // La auditoría nunca debe impedir la descarga
        }

        return Listado::exportar($request, $titulo, $columnas, $filas, 'cies_' . (Str::slug($titulo) ?: 'listado'),
            [], array_values(array_filter([$filtro !== '' ? 'Filtros: ' . $filtro : null])));
    }
}
