<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    // 1. El Administrador (Jefe)
    \App\Models\User::create([
        'name' => 'Administrador',
        'email' => 'admin@tienda.com',
        'password' => bcrypt('12345678'),
        'role' => 'administrador',
    ]);

    // 2. El Vendedor
    \App\Models\User::create([
        'name' => 'Vendedor',
        'email' => 'vendedor@tienda.com',
        'password' => bcrypt('12345678'),
        'role' => 'vendedor',
    ]);

    // 3. El Cliente
    \App\Models\User::create([
        'name' => 'Cliente Juan',
        'email' => 'cliente@tienda.com',
        'password' => bcrypt('12345678'),
        'role' => 'cliente',
    ]);
}
}
