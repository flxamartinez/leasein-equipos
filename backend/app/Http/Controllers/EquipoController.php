<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValidarEquiposRequest;
use App\Models\Equipo;
use Illuminate\Http\JsonResponse;

class EquipoController extends Controller
{
    ## GET /api/equipos: devuelve todos los equipos, ordenados por código.

    public function index(): JsonResponse
    {
        return response()->json(Equipo::orderBy('codigo')->get());
    }

    ## POST /api/validar-equipos: separa los códigos recibidos en encontrados y no encontrados.
    public function validar(ValidarEquiposRequest $request): JsonResponse
    {
        $codigos = $request->validated('codigos');
        $encontrados = Equipo::codigosEncontrados($codigos);

        return response()->json([
            'encontrados' => $encontrados,
            'no_encontrados' => array_values(array_diff($codigos, $encontrados)),
        ]);
    }
}