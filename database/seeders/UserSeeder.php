<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $rolAdmin = Role::where('nombre', 'administrador')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'admin@blckco.test'],
            [
                'name'     => 'Administrador BLCK',
                'password' => 'Cambiar_2026*',
                'role_id'  => $rolAdmin->id,
                'activo'   => true,
            ]
        );
    }
}