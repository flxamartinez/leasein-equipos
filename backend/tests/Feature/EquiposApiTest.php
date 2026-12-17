<?php

namespace Tests\Feature;

use App\Models\Equipo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquiposApiTest extends TestCase
{
    // Cada prueba arranca con la base de pruebas vacía (leasein_test, nunca la de la app).
    use RefreshDatabase;

    /**
     * Crea equipos con estos códigos; el resto de los campos los inventa la factory.
     */
    private function crearEquipos(string ...$codigos): void
    {
        foreach ($codigos as $codigo) {
            Equipo::factory()->create(['codigo' => $codigo]);
        }
    }

    public function test_lista_todos_los_equipos_ordenados_por_codigo(): void
    {
        Equipo::factory()->create(['codigo' => 'LAP-0003']);
        Equipo::factory()->create(['codigo' => 'EQ002']);
        Equipo::factory()->create(['codigo' => 'EQ001', 'fecha_entrega' => '2026-12-01']);

        $this->getJson('/api/equipos')
            ->assertOk()
            ->assertJsonCount(3)
            ->assertJsonStructure(['*' => ['id', 'codigo', 'tipo', 'cliente', 'estado', 'fecha_entrega']])
            ->assertJsonPath('0.codigo', 'EQ001')
            ->assertJsonPath('0.fecha_entrega', '2026-12-01') // fecha sin hora
            ->assertJsonPath('2.codigo', 'LAP-0003');
    }

    public function test_separa_encontrados_y_no_encontrados_como_en_el_enunciado(): void
    {
        $this->crearEquipos('EQ001', 'EQ002');

        $this->postJson('/api/validar-equipos', ['codigos' => ['EQ001', 'EQ002', 'EQ999']])
            ->assertOk()
            ->assertExactJson([
                'encontrados' => ['EQ001', 'EQ002'],
                'no_encontrados' => ['EQ999'],
            ]);
    }

    public function test_busca_por_subcadena_sin_distinguir_mayusculas(): void
    {
        $this->crearEquipos('EQ001', 'EQ-A12', 'LAP-0003');

        $this->postJson('/api/validar-equipos', ['codigos' => ['eq', 'a12', 'lap-0003', 'EQA12']])
            ->assertOk()
            ->assertExactJson([
                'encontrados' => ['eq', 'a12', 'lap-0003'],
                'no_encontrados' => ['EQA12'],
            ]);
    }

    public function test_ignora_espacios_vacios_y_repetidos(): void
    {
        $this->crearEquipos('EQ001');

        $this->postJson('/api/validar-equipos', ['codigos' => [' EQ001 ', '', 'eq001', 'EQ001', 'EQ999']])
            ->assertOk()
            ->assertExactJson([
                'encontrados' => ['EQ001'],
                'no_encontrados' => ['EQ999'],
            ]);
    }

    public function test_busca_los_comodines_de_sql_como_texto(): void
    {
        $this->crearEquipos('EQ001');

        $this->postJson('/api/validar-equipos', ['codigos' => ['%', '_']])
            ->assertOk()
            ->assertExactJson([
                'encontrados' => [],
                'no_encontrados' => ['%', '_'],
            ]);
    }

    public function test_rechaza_un_body_invalido(): void
    {
        // Lista vacía
        $this->postJson('/api/validar-equipos', ['codigos' => []])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['codigos' => 'Envía al menos un código']);

        // No es una lista
        $this->postJson('/api/validar-equipos', ['codigos' => 'EQ001'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('codigos');

        // Un código que no es texto
        $this->postJson('/api/validar-equipos', ['codigos' => [123]])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('codigos.0');
    }
}