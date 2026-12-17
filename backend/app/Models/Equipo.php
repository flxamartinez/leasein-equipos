<?php

namespace App\Models;

use Database\Factories\EquipoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    /** @use HasFactory<\Database\Factories\EquipoFactory> */
    use HasFactory;

    protected $table = 'equipos';

    ## Elonquen asume created_at y updated_at, como en el pdf no se pide esos campos lo colocamos como false
    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'tipo',
        'cliente',
        'estado',
        'fecha_entrega',
    ];

    protected function casts(): array
    {
        return [
            ## En el JSON sale como "2026-12-01", sin hora. En el front se cambiará para que se muestre en d-m-Y
            'fecha_entrega' => 'date:Y-m-d',
        ];
    }


     /**
     * Compara por subcadena y sin distinguir mayúsculas: "eq" encuentra EQ001 y EQ-A12.
     *
     * @param  list<string>  $codigos
     * @return list<string>
     */
    public static function codigosEncontrados(array $codigos): array
    {
        $existentes = static::pluck('codigo')->map(fn (string $codigo) => mb_strtolower($codigo));

        return array_values(array_filter(
            $codigos,
            fn (string $buscado) => $existentes->contains(
                fn (string $existente) => str_contains($existente, mb_strtolower($buscado))
            ),
        ));
    }
}
