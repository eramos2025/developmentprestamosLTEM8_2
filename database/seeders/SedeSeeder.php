<?php

namespace Database\Seeders;

use App\Models\Sede;
use Illuminate\Database\Seeder;

class SedeSeeder extends Seeder
{
    public function run(): void
    {
        $sedes = [
            [
                'codigo'      => 'LIMA-01',
                'nombre'      => 'Sede Lima',
                'direccion'   => 'Ca. Alfz. Mariano Santos Mateos 183, San Isidro',
                'telefono'    => '01-4231234',
                'responsable' => 'Administrador General',
                'activo'      => true,
            ],
            [
                'codigo'      => 'LIMA-02',
                'nombre'      => 'Sede Lima Norte',
                'direccion'   => 'Av. Túpac Amaru 456, Independencia',
                'telefono'    => '01-5251234',
                'responsable' => '',
                'activo'      => true,
            ],
            [
                'codigo'      => 'CALLAO-01',
                'nombre'      => 'Sede Callao',
                'direccion'   => 'Jr. Constitución 789, Callao',
                'telefono'    => '01-4291234',
                'responsable' => '',
                'activo'      => true,
            ],
            [
                'codigo'      => 'AQP-01',
                'nombre'      => 'Sede Arequipa',
                'direccion'   => 'Calle Mercaderes 100, Arequipa',
                'telefono'    => '054-211234',
                'responsable' => '',
                'activo'      => true,
            ],
        ];

        foreach ($sedes as $sede) {
            Sede::firstOrCreate(['codigo' => $sede['codigo']], $sede);
        }

        $this->command->info('✔ Sedes creadas correctamente.');
    }
}
