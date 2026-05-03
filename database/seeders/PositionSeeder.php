<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Position;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'Administrator',
                'description' => 'Full access system',
                'code' => 'ADM',
            ],
            [
                'name' => 'Risk Manager',
                'description' => 'Manage risk data and assessment',
                'code' => 'RM',
            ],
            [
                'name' => 'Officer',
                'description' => 'Input dan monitoring data',
                'code' => 'OFF',
            ],
        ];

        foreach ($data as $item) {
            Position::create($item);
        }
    }
}