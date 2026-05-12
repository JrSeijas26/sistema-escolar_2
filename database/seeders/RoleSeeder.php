<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'ADMINISTRADOR']);
        Role::create(['name' => 'PROFESOR']);
        Role::create(['name' => 'ESTUDIANTE']);
        Role::create(['name' => 'ASISTENTE']);
        Role::create(['name' => 'DIRECTOR']);
    }
}