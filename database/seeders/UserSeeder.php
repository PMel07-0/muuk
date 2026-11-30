<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            [
                'name' => 'Administrador Muuk',
                'email' => 'admin@muuk.com',
                'password' => 'AdminMuuk2026', 
                'rol' => 'admin',
            ],
            [
                'name' => 'Recepcionista',
                'email' => 'recepcion@muuk.com',
                'password' => 'Recepcion2026', 
                'rol' => 'recepcionista',
            ],
        ];

        foreach ($usuarios as $usuario) {
            User::updateOrCreate(
                ['email' => $usuario['email']],
                [
                    'name' => $usuario['name'],
                    'password' => bcrypt($usuario['password']),
                    'rol' => $usuario['rol'],
                ]
            );
        }
    }
}