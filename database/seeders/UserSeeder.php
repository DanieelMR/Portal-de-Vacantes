<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Migrar usuarios existentes al nuevo sistema de roles
        $this->migrateExistingUsers();

        // Crear usuarios de prueba para el nuevo sistema
        $this->createTestUsers();
    }

    private function migrateExistingUsers(): void
    {
        // Actualizar usuarios existentes con los nuevos roles
        User::where('email', 'admin@cuautla.tecnm.mx')->update(['rol' => User::ROLE_ADMIN]);
        
        // Migrar otros usuarios según su email
        $users = User::all();
        foreach ($users as $user) {
            if ($user->email === 'admin@cuautla.tecnm.mx') {
                $user->update(['rol' => User::ROLE_ADMIN]);
            } else {
                try {
                    $newRole = User::determineRoleFromEmail($user->email);
                    $user->update(['rol' => $newRole]);
                } catch (\InvalidArgumentException $e) {
                    // Si el email no coincide con ningún patrón, mantener rol actual o asignar EMPRESA por defecto
                    if (!in_array($user->rol, [User::ROLE_ADMIN, User::ROLE_ALUMNO, User::ROLE_EMPRESA])) {
                        $user->update(['rol' => User::ROLE_EMPRESA]);
                    }
                }
            }
        }
    }

    private function createTestUsers(): void
    {
        // Usuario administrador
        User::firstOrCreate(
            ['email' => 'admin@cuautla.tecnm.mx'],
            [
                'name' => 'Administrador del Sistema',
                'password' => Hash::make('admin123'), // Contraseña por defecto
                'rol' => User::ROLE_ADMIN
            ]
        );

        // Usuario alumno de prueba
        User::firstOrCreate(
            ['email' => '2021456789@cuautla.tecnm.mx'],
            [
                'name' => 'Estudiante 2021456789',
                'password' => Hash::make('student123'), // Contraseña por defecto
                'rol' => User::ROLE_ALUMNO
            ]
        );

        // Usuario empresa de prueba
        User::firstOrCreate(
            ['email' => 'rrhh@liddev.com'],
            [
                'name' => 'RRHH LidDev',
                'password' => Hash::make('company123'), // Contraseña por defecto
                'rol' => User::ROLE_EMPRESA
            ]
        );

        // Otro usuario empresa
        User::firstOrCreate(
            ['email' => 'contacto@empresa.com.mx'],
            [
                'name' => 'Contacto Empresa',
                'password' => Hash::make('empresa123'), // Contraseña por defecto
                'rol' => User::ROLE_EMPRESA
            ]
        );
    }
}