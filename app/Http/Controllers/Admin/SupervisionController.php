<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CajaService;
use App\Support\Listado;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Secciones de supervisión del administrador (solo lectura): Citas, Caja e Internación.
 * Las operaciones las hacen los roles responsables (recepción, caja, enfermería); aquí se consultan.
 */
class SupervisionController extends Controller
{
    public function citas(Request $request)
    {
        $desde  = $request->query('desde', Carbon::today()->subDays(7)->toDateString());
        $hasta  = $request->query('hasta', Carbon::today()->addDays(30)->toDateString());
        $estado = $request->query('estado', '');
        $medico = $request->query('medico', '');

        $q = DB::table('CITA as c')
            ->join('PACIENTE as p', 'p.COD_PAC', '=', 'c.COD_PAC')
            ->join('EMPLEADO as e', 'e.COD_EMP', '=', 'c.COD_EMP')
            ->join('SERVICIO as s', 's.COD_SRV', '=', 'c.COD_SRV')
            ->whereBetween('c.FEC_CIT', [$desde, $hasta]);
        if ($estado !== '') {
            $q->where('c.EST_CIT', $estado);
        }
        if ($medico !== '') {
            $q->where('c.COD_EMP', $medico);
        }

        $citas = (clone $q)->orderByDesc('c.FEC_CIT')->orderByDesc('c.HOR_CIT')->limit(300)
            ->get(['c.COD_CIT', 'c.FEC_CIT', 'c.HOR_CIT', 'c.EST_CIT', 'c.MOT_CIT',
                   'p.COD_PAC', 'p.NOM_PAC', 'p.APE_PAC', 'e.TIT_EMP', 'e.NOM_EMP', 'e.APE_EMP', 's.NOM_SRV']);
        $porEstado = (clone $q)->groupBy('c.EST_CIT')->selectRaw('c.EST_CIT AS est, COUNT(*) AS total')->pluck('total', 'est');

        return view('admin.supervision.citas', [
            'citas'     => $citas,
            'porEstado' => $porEstado,
            'medicos'   => DB::table('EMPLEADO')->whereNotNull('COD_ESP')->orderBy('APE_EMP')->get(['COD_EMP', 'TIT_EMP', 'NOM_EMP', 'APE_EMP']),
            'estados'   => ['Pendiente de pago', 'Confirmada', 'En espera', 'En consulta', 'Atendida', 'Cancelada', 'Expirada', 'No asistio'],
            'filtro'    => compact('desde', 'hasta', 'estado', 'medico'),
        ]);
    }

    public function caja(CajaService $cajaService)
    {
        $cajas = DB::table('CAJA as k')
            ->join('EMPLEADO as e', 'e.COD_EMP', '=', 'k.COD_EMP')
            ->orderByDesc('k.FECAPE_CAJ')->limit(50)
            ->get(['k.*', 'e.NOM_EMP', 'e.APE_EMP'])
            ->map(function ($k) use ($cajaService) {
                $r = $cajaService->resumen($k);
                $k->TOTAL = $r['total'];
                $k->ESPERADO = $r['esperado'];
                $k->ANULADOS = $r['anulados'];
                $k->DIFERENCIA = $k->MONCIE_CAJ !== null ? round((float) $k->MONCIE_CAJ - $r['esperado'], 2) : null;
                return $k;
            });

        $hoy = Carbon::today()->toDateString();
        $comprobantes = DB::table('COMPROBANTE as c')
            ->join('PACIENTE as p', 'p.COD_PAC', '=', 'c.COD_PAC')
            ->whereDate('c.FEC_COM', $hoy)
            ->orderByDesc('c.FEC_COM')
            ->get(['c.NRO_COM', 'c.FEC_COM', 'c.MONTO_COM', 'c.EST_COM', 'c.COD_CIT', 'c.COD_CAJ', 'p.NOM_PAC', 'p.APE_PAC']);

        return view('admin.supervision.caja', compact('cajas', 'comprobantes'));
    }

    public function internacion(Request $request)
    {
        $camas = $this->camas(Listado::filtros($request, 'camas'));
        $internaciones = $this->internaciones(Listado::filtros($request, 'internaciones'))->limit(200)->get();

        return view('admin.supervision.internacion', [
            'camas'         => $camas,
            'internaciones' => $internaciones,
            // Los contadores cuentan todas las camas, no solo las que pasan el filtro
            'porEstado'     => DB::table('CAMA')->selectRaw('EST_CAM AS est, COUNT(*) AS total')->groupBy('EST_CAM')->pluck('total', 'est'),
        ]);
    }

    /** Exporta a PDF o Excel las camas o las internaciones con los filtros de pantalla. */
    public function internacionExportar(Request $request, string $lista)
    {
        abort_unless(in_array($lista, ['camas', 'internaciones'], true), 404);
        $f = Listado::filtros($request, $lista);
        $fmt = fn ($d) => $d ? Carbon::parse($d)->format('d/m/Y H:i') : '—';

        if ($lista === 'camas') {
            $filas = $this->camas($f)->map(function ($c) use ($fmt) {
                $extra = collect([
                    $c->AIS_INT ? "Aislamiento: {$c->AIS_INT}" : null,
                    $c->LIMPIEZA ? "{$c->LIMPIEZA->TIP_LIM} · {$c->LIMPIEZA->EST_LIM}" . ($c->LIMPIEZA->MOT_LIM ? " ({$c->LIMPIEZA->MOT_LIM})" : '') : null,
                ])->filter()->implode(' / ');

                return [trim("{$c->NOM_SAL} {$c->UBI_SAL}"), $c->NRO_CAM, $c->EST_CAM,
                    $c->NOM_PAC ? "{$c->NOM_PAC} {$c->APE_PAC}" : '—', $fmt($c->FECING_INT), $extra ?: '—'];
            })->all();

            return Listado::exportar($request, 'Estado de camas', ['Sala', 'Cama', 'Estado', 'Paciente internado', 'Desde', 'Limpieza / aislamiento'],
                $filas, 'cies_camas', $f);
        }

        $filas = $this->internaciones($f)->get()->map(fn ($i) => [
            $i->COD_INT, "{$i->NOM_PAC} {$i->APE_PAC}", trim("{$i->TIT_EMP} {$i->NOM_EMP} {$i->APE_EMP}"),
            $fmt($i->FECING_INT), $fmt($i->FECALT_INT), $i->MOT_INT, $i->EST_INT,
        ])->all();

        return Listado::exportar($request, 'Internaciones', ['Código', 'Paciente', 'Médico', 'Ingreso', 'Alta', 'Motivo', 'Estado'],
            $filas, 'cies_internaciones', $f);
    }

    private function camas(array $f)
    {
        $camas = DB::table('CAMA as c')
            ->join('SALA as s', 's.COD_SAL', '=', 'c.COD_SAL')
            ->leftJoin('INTERNACION as i', function ($j) {
                $j->on('i.COD_CAM', '=', 'c.COD_CAM')->where('i.EST_INT', 'Internado');
            })
            ->leftJoin('PACIENTE as p', 'p.COD_PAC', '=', 'i.COD_PAC')
            ->when($f['q'], function ($w) use ($f) {
                $like = '%' . $f['q'] . '%';
                $w->where(fn ($x) => $x->where('s.NOM_SAL', 'like', $like)->orWhere('c.NRO_CAM', 'like', $like)
                    ->orWhere('c.EST_CAM', 'like', $like)->orWhere('p.NOM_PAC', 'like', $like)
                    ->orWhere('p.APE_PAC', 'like', $like)->orWhere('i.AIS_INT', 'like', $like));
            })
            ->orderBy('s.NOM_SAL')->orderBy('c.NRO_CAM')
            ->get(['c.COD_CAM', 'c.NRO_CAM', 'c.EST_CAM', 's.NOM_SAL', 's.UBI_SAL',
                   'i.COD_INT', 'i.FECING_INT', 'i.MOT_INT', 'i.AIS_INT', 'p.NOM_PAC', 'p.APE_PAC']);

        // AJ08: limpieza pendiente o en proceso de cada cama
        $limpiezas = DB::table('LIMPIEZA_CAMA')->where('EST_LIM', '<>', 'Completada')->get()->keyBy('COD_CAM');
        $camas->each(fn ($c) => $c->LIMPIEZA = $limpiezas[$c->COD_CAM] ?? null);

        return $camas;
    }

    private function internaciones(array $f)
    {
        return DB::table('INTERNACION as i')
            ->join('PACIENTE as p', 'p.COD_PAC', '=', 'i.COD_PAC')
            ->join('EMPLEADO as e', 'e.COD_EMP', '=', 'i.COD_EMP')
            ->when($f['desde'], fn ($w) => $w->whereDate('i.FECING_INT', '>=', $f['desde']))
            ->when($f['hasta'], fn ($w) => $w->whereDate('i.FECING_INT', '<=', $f['hasta']))
            ->when($f['q'], function ($w) use ($f) {
                $like = '%' . $f['q'] . '%';
                $w->where(fn ($x) => $x->where('i.COD_INT', 'like', $like)->orWhere('p.NOM_PAC', 'like', $like)
                    ->orWhere('p.APE_PAC', 'like', $like)->orWhere('e.NOM_EMP', 'like', $like)
                    ->orWhere('e.APE_EMP', 'like', $like)->orWhere('i.MOT_INT', 'like', $like)
                    ->orWhere('i.EST_INT', 'like', $like));
            })
            ->orderByDesc('i.FECING_INT')
            ->select('i.*', 'p.NOM_PAC', 'p.APE_PAC', 'e.TIT_EMP', 'e.NOM_EMP', 'e.APE_EMP');
    }
}
