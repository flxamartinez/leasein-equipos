<?php

namespace Database\Seeders;

use App\Models\Equipo;
use Illuminate\Database\Seeder;

class EquipoSeeder extends Seeder
{
    /**
     * Carga equipos de ejemplo con datos fijos.
     *
     * Usa upsert por código: si el equipo ya existe lo actualiza en vez de duplicarlo,
     * así el seeder puede correr en cada arranque del contenedor.
     */
    public function run(): void
    {
        $filas = [
            // código     tipo          cliente                    estado              fecha de entrega
            ['EQ001',    'Laptop',     'Constructora Horizonte',  'Alquilado',        '2026-10-05'],
            ['EQ002',    'Laptop',     'Constructora Horizonte',  'Alquilado',        '2026-10-05'],
            ['EQ003',    'Monitor',    'Logística Andina',        'Alquilado',        '2026-09-18'],
            ['EQ004',    'Desktop',    'Logística Andina',        'Alquilado',        '2026-09-18'],
            ['EQ005',    'Laptop',     null,                      'Disponible',       null],
            ['EQ006',    'Tablet',     'Agroindustrias del Sur',  'Reservado',        '2027-01-12'],
            ['EQ007',    'Impresora',  null,                      'En mantenimiento', null],
            ['EQ008',    'Laptop',     'Estudio Contable Ríos',   'Alquilado',        '2026-11-20'],
            ['EQ009',    'Monitor',    null,                      'Disponible',       null],
            ['EQ010',    'Laptop',     'Textiles Pacífico',       'Alquilado',        '2026-08-02'],
            ['EQ011',    'Desktop',    'Textiles Pacífico',       'Alquilado',        '2026-08-02'],
            ['EQ012',    'Smartphone', 'Inmobiliaria Los Olivos', 'Reservado',        '2027-01-05'],
            ['EQ-A12',   'Laptop',     'Consultora Nexo',         'Alquilado',        '2026-12-01'],
            ['EQ-A15',   'Monitor',    'Consultora Nexo',         'Alquilado',        '2026-12-01'],
            ['EQ-B07',   'Proyector',  null,                      'Disponible',       null],
            ['EQ-C33',   'Tablet',     'Instituto Valle Alto',    'Alquilado',        '2026-07-15'],
            ['LAP-0001', 'Laptop',     'Instituto Valle Alto',    'Alquilado',        '2026-07-15'],
            ['LAP-0002', 'Laptop',     'Agroindustrias del Sur',  'Alquilado',        '2026-06-30'],
            ['LAP-0003', 'Laptop',     null,                      'En mantenimiento', null],
            ['LAP-0004', 'Laptop',     'Estudio Contable Ríos',   'Reservado',        '2026-12-28'],
            ['MON-0101', 'Monitor',    'Logística Andina',        'Alquilado',        '2026-09-18'],
            ['MON-0102', 'Monitor',    null,                      'Disponible',       null],
            ['MON-0103', 'Monitor',    'Inmobiliaria Los Olivos', 'Alquilado',        '2026-10-22'],
            ['TAB-0201', 'Tablet',     'Constructora Horizonte',  'Alquilado',        '2026-11-11'],
            ['TAB-0202', 'Tablet',     null,                      'Disponible',       null],
            ['IMP-0301', 'Impresora',  'Textiles Pacífico',       'Alquilado',        '2026-08-02'],
            ['PRY-0401', 'Proyector',  'Consultora Nexo',         'Reservado',        '2027-02-01'],
        ];

        $equipos = array_map(
            fn (array $fila) => array_combine(['codigo', 'tipo', 'cliente', 'estado', 'fecha_entrega'], $fila),
            $filas,
        );

        Equipo::upsert($equipos, uniqueBy: ['codigo'], update: ['tipo', 'cliente', 'estado', 'fecha_entrega']);
    }
}
