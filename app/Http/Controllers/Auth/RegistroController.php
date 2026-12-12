<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Services\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/**
 * RF003 / RN07: registro de paciente nuevo desde el Dashboard público.
 * El CI identifica al paciente (no se crea otra ficha si ya existe), se exige aceptar
 * el aviso de privacidad y los términos de uso, y se crean la ficha PACIENTE y su
 * cuenta USUARIO con rol Paciente (ROL006). El nombre de usuario es el CI.
 */
class RegistroController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ci'          => ['required', 'regex:/^[0-9]{5,10}$/'],
            'nombres'     => ['required', 'string', 'min:2', 'max:40', 'regex:/^[\\pL ]+$/u'],
            'apellidos'   => ['required', 'string', 'min:2', 'max:40', 'regex:/^[\\pL ]+$/u'],
            'sexo'        => ['required', 'in:M,F'],
            'fecnac'      => ['required', 'date_format:Y-m-d', 'before:today', 'after:' . now()->subYears(120)->toDateString()],
            'estciv'      => ['required', 'in:Soltero,Casado,Divorciado,Viudo,Concubino'],
            'telefono'    => ['required', 'regex:/^([67][0-9]{7}|[234][0-9]{6})$/'],
            'correo'      => ['required', 'email:rfc,filter', 'max:60'],
            'direccion'   => ['required', 'string', 'min:5', 'max:100', 'regex:/\\pL/u'],
            'clave'       => ['required', 'string', 'min:8', 'max:72', 'regex:/^(?=.*\\pL)(?=.*[0-9]).+$/u', 'different:ci', 'confirmed'],
            'privacidad'  => ['accepted'],
            'terminos'    => ['accepted'],
        ], [
            'ci.required'          => 'Escribe tu número de CI.',
            'ci.regex'             => 'El CI debe tener solo números, entre 5 y 10 dígitos.',
            'nombres.required'     => 'Escribe tus nombres.',
            'nombres.min'          => 'Los nombres deben tener al menos 2 letras.',
            'nombres.max'          => 'Los nombres pueden tener hasta 40 caracteres.',
            'nombres.regex'        => 'Los nombres solo pueden tener letras y espacios (sin puntos, comas ni números).',
            'apellidos.required'   => 'Escribe tus apellidos.',
            'apellidos.min'        => 'Los apellidos deben tener al menos 2 letras.',
            'apellidos.max'        => 'Los apellidos pueden tener hasta 40 caracteres.',
            'apellidos.regex'      => 'Los apellidos solo pueden tener letras y espacios (sin puntos, comas ni números).',
            'sexo.required'        => 'Selecciona el sexo.',
            'sexo.in'              => 'Selecciona un sexo válido.',
            'fecnac.required'      => 'Indica tu fecha de nacimiento.',
            'fecnac.date_format'   => 'La fecha de nacimiento no es válida.',
            'fecnac.before'        => 'La fecha de nacimiento debe ser anterior a hoy.',
            'fecnac.after'         => 'La fecha de nacimiento no es válida (más de 120 años).',
            'estciv.required'      => 'Selecciona el estado civil.',
            'estciv.in'            => 'Selecciona un estado civil válido.',
            'telefono.required'    => 'Escribe tu teléfono o celular.',
            'telefono.regex'       => 'Celular de 8 dígitos (empieza en 6 o 7) o teléfono fijo de 7 dígitos (empieza en 2, 3 o 4).',
            'correo.required'      => 'Escribe tu correo electrónico.',
            'correo.email'         => 'El correo no es válido (ejemplo: nombre@correo.com).',
            'correo.max'           => 'El correo puede tener hasta 60 caracteres.',
            'direccion.required'   => 'Escribe tu dirección.',
            'direccion.min'        => 'La dirección debe tener al menos 5 caracteres.',
            'direccion.max'        => 'La dirección puede tener hasta 100 caracteres.',
            'direccion.regex'      => 'La dirección debe incluir el nombre de la zona o la calle.',
            'clave.required'       => 'Escribe una contraseña.',
            'clave.min'            => 'La contraseña debe tener al menos 8 caracteres.',
            'clave.max'            => 'La contraseña puede tener hasta 72 caracteres.',
            'clave.regex'          => 'La contraseña debe tener letras y números.',
            'clave.different'      => 'La contraseña no puede ser igual a tu CI.',
            'clave.confirmed'      => 'La confirmación no coincide con la contraseña.',
            'privacidad.accepted'  => 'Debes aceptar el aviso de privacidad.',
            'terminos.accepted'    => 'Debes aceptar los términos de uso.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator, 'registro')->withInput($request->except('clave', 'clave_confirmation'));
        }

        $ci = $request->ci;

        // RN07: antes de crear la ficha se busca por CI. Mensaje neutro para no confirmar datos de terceros.
        $existe = DB::table('PACIENTE')->where('CI_PAC', $ci)->exists()
            || DB::table('USUARIO')->where('USR_USR', $ci)->exists();
        if ($existe) {
            return back()->withErrors([
                'ci' => 'Ya existe una ficha con ese CI. Si es tuya, ingresa con tu CI o recupera tu contraseña.',
            ], 'registro')->withInput($request->except('clave', 'clave_confirmation'));
        }

        $codUsr = DB::transaction(function () use ($request, $ci) {
            $sigPac = (int) DB::table('PACIENTE')
                ->lockForUpdate()
                ->max(DB::raw('CAST(SUBSTRING(COD_PAC, 4) AS UNSIGNED)')) + 1;
            $codPac = sprintf('PAC%07d', $sigPac);

            $sigUsr = (int) DB::table('USUARIO')
                ->lockForUpdate()
                ->max(DB::raw('CAST(SUBSTRING(COD_USR, 4) AS UNSIGNED)')) + 1;
            $codUsr = sprintf('USR%05d', $sigUsr);

            DB::table('PACIENTE')->insert([
                'COD_PAC'    => $codPac,
                'CI_PAC'     => $ci,
                'NOM_PAC'    => trim($request->nombres),
                'APE_PAC'    => trim($request->apellidos),
                'SEX_PAC'    => $request->sexo,
                'FECNAC_PAC' => $request->fecnac,
                'ESTCIV_PAC' => $request->estciv,
                'TEL_PAC'    => $request->telefono,
                'COR_PAC'    => mb_strtolower(trim($request->correo)),
                'DIR_PAC'    => trim($request->direccion),
            ]);

            DB::table('USUARIO')->insert([
                'COD_USR'    => $codUsr,
                'USR_USR'    => $ci,
                'CON_USR'    => Hash::make($request->clave),
                'EST_USR'    => 'Activo',
                'INTFAL_USR' => 0,
                'CAMCON_USR' => 0, // la clave la eligió el propio paciente
                'COD_ROL'    => 'ROL006',
                'COD_EMP'    => null,
                'COD_PAC'    => $codPac,
            ]);

            $usuario = Usuario::where('COD_USR', $codUsr)->first();

            Auditoria::registrar(
                'Registro paciente', 'Baja', 'DOM01', 'PACIENTE', $codPac,
                "Autorregistro del paciente {$codPac} (CI {$ci}) con aceptación de privacidad y términos",
                $usuario, $codPac
            );

            return $codUsr;
        });

        $usuario = Usuario::where('COD_USR', $codUsr)->first();
        $usuario->FECULT_USR = now();
        $usuario->save();

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->intended(route('panel'))->with('ok', 'Cuenta creada. Tu usuario es tu número de CI.');
    }
}
