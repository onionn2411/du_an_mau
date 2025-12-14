<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
        ['email' => 'admin@gmail.vn'],
        [
            'name' => 'Quản trị viên',
            'password' => bcrypt('12345678'),
            'role' => 'admin'
        ]
    );
    }
}
