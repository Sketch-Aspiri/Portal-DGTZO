<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Tutoriales\CatalogoGuias;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Aviso de privacidad: público (se consulta antes de registrarse); con sesión completa usa el marco normal. */
class PrivacyNoticeController extends Controller
{
    public function __invoke(Request $request, CatalogoGuias $catalogo): View
    {
        $datos = array_map(
            fn (mixed $valor): ?string => filled($valor) ? trim((string) $valor) : null,
            (array) config('privacidad'),
        );

        return view('privacidad.index', [
            'completa' => $catalogo->sesionCompleta($request->user()),
            'datos' => $datos,
            // El correo de la Unidad es opcional; lo demás lo exige la ley.
            'incompleto' => in_array(null, array_diff_key($datos, ['unidad_correo' => null]), true),
        ]);
    }
}
