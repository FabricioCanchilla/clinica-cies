<?php

namespace App\Http\Controllers\Paciente;

use App\Http\Controllers\Controller;
use App\Services\CitaService;
use App\Services\InsumoService;
use App\Support\Listado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private CitaService $citas, private InsumoService $insumos)
    {
    }

    public function index(Request $request): View
    {
        $usuario = auth()->user();

        $paciente = null;

        if ($usuario->COD_PAC) {
            $paciente = DB::table('PACIENTE')
                ->where('COD_PAC', $usuario->COD_PAC)
                ->first();
        }

        // Las citas salen de CitaService: traen médico, servicio y el vencimiento del bloqueo
        $citas = collect();

        if ($paciente) {
            $f = $this->filtros($request, 'citas');
            $citas = $this->citas->citasDelPaciente($paciente->COD_PAC, $f['desde'], $f['hasta'], $f['q']);
        }

        $recetas = collect();

        if ($paciente) {
            $recetas = $this->recetasQuery($paciente->COD_PAC, $this->filtros($request, 'recetas'))->get();
        }

        $historial = collect();

        if ($paciente) {
            $f = $this->filtros($request, 'historial');
            $historial = $this->historialQuery($paciente->COD_PAC, $f)->get();
        }

        // RF016: comprobantes de insumos entregados por familiares
        $insumos = $paciente ? $this->insumos->comprobantesDelPaciente($paciente->COD_PAC) : collect();

        // RF010 / RN31: el paciente ve solo los resultados publicados
        $resultados = collect();
        // RF013: historial de pagos con sus comprobantes
        $pagos = collect();

        if ($paciente) {
            $resultados = $this->resultadosQuery($paciente->COD_PAC, $this->filtros($request, 'resultados'))->get();

            $f = $this->filtros($request, 'pagos');
            $pagos = $this->pagosQuery($paciente->COD_PAC, $f)->get();
        }

        return view('paciente.dashboard', [
            'resultados' => $resultados,
            'pagos'      => $pagos,
            'insumos'   => $insumos,
            'paciente'  => $paciente,
            'citas'     => $citas,
            'recetas'   => $recetas,
            'historial' => $historial,
        ]);
    }

    private function filtros(Request $request, string $pref): array
    {
        return Listado::filtros($request, $pref);
    }

    private function historialQuery(string $codPac, array $f)
    {
        return DB::table('CONSULTA as co')
            ->join('HISTORIA_CLINICA as h', 'co.COD_HIS', '=', 'h.COD_HIS')
            ->where('h.COD_PAC', $codPac)
            ->join('EMPLEADO as e', 'e.COD_EMP', '=', 'co.COD_EMP')
            ->leftJoin('ESPECIALIDAD as es', 'es.COD_ESP', '=', 'e.COD_ESP')
            ->when($f['desde'], fn ($w) => $w->whereDate('co.FEC_CNS', '>=', $f['desde']))
            ->when($f['hasta'], fn ($w) => $w->whereDate('co.FEC_CNS', '<=', $f['hasta']))
            ->when($f['q'], function ($w) use ($f) {
                $like = '%' . $f['q'] . '%';
                $w->where(fn ($x) => $x->where('co.DIA_CNS', 'like', $like)->orWhere('co.PLA_CNS', 'like', $like)
                    ->orWhere('e.NOM_EMP', 'like', $like)->orWhere('e.APE_EMP', 'like', $like)
                    ->orWhere('es.DES_ESP', 'like', $like));
            })
            ->select('co.FEC_CNS', 'co.DIA_CNS', 'co.PLA_CNS', 'e.TIT_EMP', 'e.NOM_EMP', 'e.APE_EMP', 'es.DES_ESP')
            ->orderByDesc('co.FEC_CNS');
    }

    private function pagosQuery(string $codPac, array $f)
    {
        return DB::table('PAGO as p')
            ->join('CITA as ci', 'ci.COD_CIT', '=', 'p.COD_CIT')
            ->join('METODO_PAGO as m', 'm.COD_MET', '=', 'p.COD_MET')
            ->join('SERVICIO as s', 's.COD_SRV', '=', 'ci.COD_SRV')
            ->where('ci.COD_PAC', $codPac)
            ->when($f['desde'], fn ($w) => $w->whereDate('p.FEC_PAG', '>=', $f['desde']))
            ->when($f['hasta'], fn ($w) => $w->whereDate('p.FEC_PAG', '<=', $f['hasta']))
            ->when($f['q'], function ($w) use ($f) {
                $like = '%' . $f['q'] . '%';
                $w->where(fn ($x) => $x->where('p.COD_CIT', 'like', $like)->orWhere('s.NOM_SRV', 'like', $like)
                    ->orWhere('m.DES_MET', 'like', $like)->orWhere('p.EST_PAG', 'like', $like));
            })
            ->orderByDesc('p.FEC_PAG')
            ->select('p.COD_PAG', 'p.FEC_PAG', 'p.MON_PAG', 'p.TIP_PAG', 'p.EST_PAG', 'p.COD_CIT', 'p.COD_CAJ',
                     'm.DES_MET', 's.NOM_SRV', 's.PRE_SRV');
    }

    private function recetasQuery(string $codPac, array $f)
    {
        return DB::table('RECETA as r')
            ->join('CONSULTA as co', 'r.COD_CNS', '=', 'co.COD_CNS')
            ->join('CITA as ci', 'co.COD_CIT', '=', 'ci.COD_CIT')
            ->where('ci.COD_PAC', $codPac)
            ->when($f['desde'], fn ($w) => $w->whereDate('r.FEC_REC', '>=', $f['desde']))
            ->when($f['hasta'], fn ($w) => $w->whereDate('r.FEC_REC', '<=', $f['hasta']))
            ->when($f['q'], function ($w) use ($f) {
                $like = '%' . $f['q'] . '%';
                $w->where(fn ($x) => $x->where('r.OBS_REC', 'like', $like)->orWhere('r.EST_REC', 'like', $like)
                    ->orWhere('r.COD_REC', 'like', $like));
            })
            ->orderByDesc('r.FEC_REC')
            ->select('r.COD_REC', 'r.FEC_REC', 'r.EST_REC', 'r.OBS_REC');
    }

    /** RF010 / RN31: el paciente ve solo los resultados publicados. */
    private function resultadosQuery(string $codPac, array $f)
    {
        return DB::table('RESULTADO_EXAMEN as r')
            ->join('ORDEN_EXAMEN as o', 'o.COD_ORD', '=', 'r.COD_ORD')
            ->join('SERVICIO as s', 's.COD_SRV', '=', 'o.COD_SRV')
            ->join('CONSULTA as co', 'co.COD_CNS', '=', 'o.COD_CNS')
            ->join('CITA as ci', 'ci.COD_CIT', '=', 'co.COD_CIT')
            ->where('ci.COD_PAC', $codPac)
            ->where('r.EST_RES', 'Publicado')
            ->when($f['desde'], fn ($w) => $w->whereDate('r.FEC_RES', '>=', $f['desde']))
            ->when($f['hasta'], fn ($w) => $w->whereDate('r.FEC_RES', '<=', $f['hasta']))
            ->when($f['q'], function ($w) use ($f) {
                $like = '%' . $f['q'] . '%';
                $w->where(fn ($x) => $x->where('s.NOM_SRV', 'like', $like)->orWhere('r.DES_RES', 'like', $like)
                    ->orWhere('o.COD_ORD', 'like', $like));
            })
            ->orderByDesc('r.FEC_RES')
            ->select('r.COD_RES', 'r.FEC_RES', 'r.DES_RES', 'r.CRI_RES', 'r.ARC_RES', 'o.COD_ORD', 's.NOM_SRV');
    }

    /** Exporta (PDF o Excel) una de las listas del panel con los mismos filtros de pantalla. */
    public function exportar(Request $request, string $lista)
    {
        abort_unless(in_array($lista, ['citas', 'historial', 'pagos', 'recetas', 'resultados'], true), 404);

        $paciente = $this->pacienteActual();
        $f = $this->filtros($request, $lista);
        $fmt = fn ($d, $h = false) => \Carbon\Carbon::parse($d)->format($h ? 'd/m/Y H:i' : 'd/m/Y');

        [$titulo, $columnas, $filas] = match ($lista) {
            'citas' => ['Mis citas médicas', ['Fecha', 'Hora', 'Médico', 'Servicio', 'Motivo', 'Estado'],
                $this->citas->citasDelPaciente($paciente->COD_PAC, $f['desde'], $f['hasta'], $f['q'])->map(fn ($c) => [
                    $fmt($c->FEC_CIT), substr($c->HOR_CIT, 0, 5), trim("{$c->TIT_EMP} {$c->NOM_EMP} {$c->APE_EMP}"),
                    $c->NOM_SRV, $c->MOT_CIT ?? 'Sin motivo registrado', $c->EST_CIT,
                ])->all()],
            'historial' => ['Historial médico', ['Fecha', 'Médico tratante', 'Diagnóstico', 'Tratamiento'],
                $this->historialQuery($paciente->COD_PAC, $f)->get()->map(fn ($c) => [
                    $fmt($c->FEC_CNS, true),
                    trim("{$c->TIT_EMP} {$c->NOM_EMP} {$c->APE_EMP}") . ($c->DES_ESP ? " ({$c->DES_ESP})" : ''),
                    $c->DIA_CNS ?? 'No registrado',
                    $c->PLA_CNS ?? 'No registrado',
                ])->all()],
            'pagos' => ['Historial de pagos', ['Fecha', 'Cita / servicio', 'Tipo', 'Monto (Bs)', 'Método', 'Estado'],
                $this->pagosQuery($paciente->COD_PAC, $f)->get()->map(fn ($p) => [
                    $fmt($p->FEC_PAG, true),
                    "{$p->COD_CIT} - {$p->NOM_SRV}",
                    $p->TIP_PAG === 'Adelanto' ? 'Anticipo' : 'Saldo',
                    number_format($p->MON_PAG, 2),
                    $p->DES_MET,
                    $p->EST_PAG,
                ])->all()],
            'recetas' => ['Mis recetas médicas', ['Código', 'Fecha', 'Estado', 'Observaciones'],
                $this->recetasQuery($paciente->COD_PAC, $f)->get()->map(fn ($r) => [
                    $r->COD_REC, $fmt($r->FEC_REC), $r->EST_REC, $r->OBS_REC ?? 'Sin observaciones',
                ])->all()],
            'resultados' => ['Mis resultados de laboratorio', ['Fecha', 'Examen', 'Orden', 'Resultado', 'Valor crítico'],
                $this->resultadosQuery($paciente->COD_PAC, $f)->get()->map(fn ($r) => [
                    $fmt($r->FEC_RES, true), $r->NOM_SRV, $r->COD_ORD, $r->DES_RES, $r->CRI_RES ? 'Sí' : 'No',
                ])->all()],
        };

        \App\Services\Auditoria::registrar('Exportar ' . $lista, 'Baja', 'DOM03', 'PACIENTE', $paciente->COD_PAC,
            "El paciente exportó «{$titulo}» (" . ($request->query('formato') === 'xlsx' ? 'Excel' : 'PDF') . ')', codPac: $paciente->COD_PAC);

        return Listado::exportar($request, $titulo, $columnas, $filas, 'cies_' . $lista, $f,
            ["Paciente: {$paciente->NOM_PAC} {$paciente->APE_PAC} ({$paciente->COD_PAC}) · CI {$paciente->CI_PAC}"]);
    }

    private function pacienteActual(): object
    {
        $codPac = auth()->user()->COD_PAC;
        abort_if(!$codPac, 403);
        $paciente = DB::table('PACIENTE')->where('COD_PAC', $codPac)->first();
        abort_if(!$paciente, 404);

        return $paciente;
    }

    /** RF014: el paciente actualiza sus datos de contacto. Nombre, CI y fecha de nacimiento los corrige recepción. */
    public function actualizarPerfil(\Illuminate\Http\Request $request)
    {
        $codPac = auth()->user()->COD_PAC;
        abort_if(!$codPac, 403);

        $datos = $request->validate([
            'telefono'  => ['required', 'regex:/^[0-9]{7,8}$/'],
            'correo'    => ['required', 'email', 'max:60'],
            'direccion' => ['required', 'string', 'max:100'],
            'estciv'    => ['required', 'in:Soltero,Casado,Divorciado,Viudo,Concubino'],
        ], [
            'telefono.regex' => 'El teléfono debe tener 7 u 8 dígitos.',
            'correo.email'   => 'El correo no es válido.',
        ]);

        $antes = DB::table('PACIENTE')->where('COD_PAC', $codPac)->first();

        DB::table('PACIENTE')->where('COD_PAC', $codPac)->update([
            'TEL_PAC'    => $datos['telefono'],
            'COR_PAC'    => mb_strtolower(trim($datos['correo'])),
            'DIR_PAC'    => trim($datos['direccion']),
            'ESTCIV_PAC' => $datos['estciv'],
        ]);

        $cambios = collect([
            'teléfono'     => [$antes->TEL_PAC, $datos['telefono']],
            'correo'       => [$antes->COR_PAC, mb_strtolower(trim($datos['correo']))],
            'dirección'    => [$antes->DIR_PAC, trim($datos['direccion'])],
            'estado civil' => [$antes->ESTCIV_PAC, $datos['estciv']],
        ])->filter(fn ($v) => $v[0] !== $v[1])->keys()->implode(', ');

        \App\Services\Auditoria::registrar('Actualizar perfil', 'Baja', 'DOM01', 'PACIENTE', $codPac,
            'El paciente actualizó: ' . ($cambios ?: 'sin cambios'), codPac: $codPac);

        return redirect()->route('paciente.dashboard')->with('ok', 'Tus datos se actualizaron.');
    }

    /** RF011: descarga de la receta en PDF (dompdf), solo las del propio paciente. */
    public function recetaPdf(string $codRec)
    {
        $codPac = auth()->user()->COD_PAC;
        abort_if(!$codPac, 403);

        $r = DB::table('RECETA as r')
            ->join('CONSULTA as co', 'co.COD_CNS', '=', 'r.COD_CNS')
            ->join('CITA as ci', 'ci.COD_CIT', '=', 'co.COD_CIT')
            ->join('EMPLEADO as e', 'e.COD_EMP', '=', 'co.COD_EMP')
            ->join('PACIENTE as p', 'p.COD_PAC', '=', 'ci.COD_PAC')
            ->where('r.COD_REC', $codRec)->where('ci.COD_PAC', $codPac)
            ->first(['r.*', 'co.DIA_CNS', 'e.TIT_EMP', 'e.NOM_EMP', 'e.APE_EMP', 'p.NOM_PAC', 'p.APE_PAC', 'p.CI_PAC', 'p.COD_PAC']);
        abort_if(!$r, 404);

        $items = DB::table('DETALLE_RECETA as d')
            ->join('MEDICAMENTO as m', 'm.COD_MED', '=', 'd.COD_MED')
            ->join('VIA_ADMIN as v', 'v.COD_VIA', '=', 'd.COD_VIA')
            ->where('d.COD_REC', $codRec)
            ->get(['m.DES_MED', 'd.DOS_DRE', 'd.FRE_DRE', 'd.DUR_DRE', 'v.DES_VIA']);

        $html = view('paciente.receta-pdf', ['r' => $r, 'items' => $items])->render();

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A5', 'portrait');
        $dompdf->render();

        \App\Services\Auditoria::registrar('Descargar receta', 'Baja', 'DOM03', 'RECETA', $codRec,
            "El paciente descargó la receta {$codRec} en PDF", codPac: $codPac);

        return response($dompdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"{$codRec}.pdf\"",
        ]);
    }
}
