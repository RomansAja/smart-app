<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RiskLikelihood;
use App\Models\RiskImpact;
use App\Models\RiskTreatment;

class RiskMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $data = [
            ['name' => 'Sangat Rendah', 'score' => 1],
            ['name' => 'Rendah', 'score' => 2],
            ['name' => 'Sedang', 'score' => 3],
            ['name' => 'Tinggi', 'score' => 4],
            ['name' => 'Sangat Tinggi', 'score' => 5],
        ];

        // Risk Likelihood
        foreach ($data as $item) {
            RiskLikelihood::create($item);
        }

        // Risk Impact
        foreach ($data as $item) {
            RiskImpact::create($item);
        }

        // Risk Treatment
        foreach ($data as $item) {
            RiskTreatment::create($item);
        }
    }
}
