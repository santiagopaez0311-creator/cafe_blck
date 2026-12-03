<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nombre' => 'supervisor', 'descripcion' => 'Revisa reportes y cierres'],
            ['nombre' => 'administrador', 'descripcion' => 'Acceso total al sistema'],
            ['nombre' => 'cajero',        'descripcion' => 'Cuentas, pagos y cierres'],
            ['nombre' => 'mesero',        'descripcion' => 'Mesas y pedidos'],
        ];

        foreach ($roles as $rol) {
            Role::updateOrCreate(['nombre' => $rol['nombre']], $rol);
        }
    }
}