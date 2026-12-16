<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем администратора
        User::create([
            'name' => 'Администратор',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        // Создаем обычного пользователя
        User::create([
            'name' => 'Обычный Водитель',
            'username' => 'driver',
            'email' => 'driver@example.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        // Создаем машины, привязанные к водителю
        $this->call(CarSeeder::class);
    }
}