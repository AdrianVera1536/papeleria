<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Persona;

class PersonaSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nombre' => 'Administrador General',
                'email'  => 'admin@papeleria.com',
                'password' => Hash::make('admin123'),
                'rol' => 'Administrador',
            ],
            [
                'nombre' => 'Empleado Ventas',
                'email'  => 'empleado@papeleria.com',
                'password' => Hash::make('empleado123'),
                'rol' => 'Empleado',
            ],
            [
                'nombre' => 'Cliente Regular',
                'email'  => 'cliente@papeleria.com',
                'password' => Hash::make('cliente123'),
                'rol' => 'Cliente',
            ],
            [
                'nombre' => 'Proveedor Local',
                'email'  => 'proveedor@papeleria.com',
                'password' => Hash::make('proveedor123'),
                'rol' => 'Proveedor',
            ],
            [
                'nombre' => 'Cajero Principal',
                'email'  => 'cajero@papeleria.com',
                'password' => Hash::make('cajero123'),
                'rol' => 'Cajero',
            ],
        ];

        foreach ($users as $u) {
            Persona::updateOrCreate(
                ['email' => $u['email']],
                $u
            );
        }
    }
}
