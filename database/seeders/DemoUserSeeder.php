<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'sbcigestion@gmail.com'],
            [
                'name' => 'SBCI Gestion',
                'password' => Hash::make('SBCI2025!'),
            ]
        );
    }
}
