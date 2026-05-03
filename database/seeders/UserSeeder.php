<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Position;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminPosition = Position::where('code', 'ADM')->first();
        $spiPosition = Position::where('code', 'SPI')->first();

        $data = [
            [
                'name' => 'Admin',
                'username' => 'admin',
                'password' => 'admin123',
                'role' => 'admin',
                'position_id' => $adminPosition->id ?? null,
            ],
            [
                'name' => 'SPI',
                'username' => 'spi',
                'password' => 'spi123',
                'role' => 'spi',
                'position_id' => $spiPosition->id ?? null,
            ],
        ];

        foreach ($data as $item) {
            User::create($item);
        }
    }
}