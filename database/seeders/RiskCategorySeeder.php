<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RiskCategory;

class RiskCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'Risiko Strategi dan Kebijakan',
                'description' => 'Perubahan kebijakan di lingkungan perusahaan. Kebijakan perusahaan sebagai respon terhadap perubahan kebijakan eksternal',
            ],
            [
                'name' => 'Risiko Operasional',
                'description' => 'Risiko Operasional yang kemungkinan terjadi dan terjadi pada saat operasional yaitu pada sistem dan proses.',
            ],
            [
                'name' => 'Risiko Kepatuhan',
                'description' => 'Risiko Kepatuhan yang terjadi karena di internal kepegawaian perusahaan karena pelanggaran kedisiplinan.',
            ],
            [
                'name' => 'Risiko Finansial',
                'description' => 'Risiko Finansial yaitu kegagalan tata kelola keuangan yang bersifat merugikan baik oleh pihak perusahaan maupun pihak eksternal',
            ],
            [
                'name' => 'Risiko Fraud',
                'description' => 'Risiko Fraud yang kemungkinan terjadi dan akan terjadi disisi kecurangan.',
            ],
            [
                'name' => 'Risiko Reputasi',
                'description' => 'Risiko Reputasi yaitu risiko yang kemungkinan terjadi dan akan terjadi dikarenakan stigma negatif publik dari suatu kejadian negatif',
            ],
            [
                'name' => 'Risiko Hukum',
                'description' => 'Risiko Hukum yaitu risiko yang kemungkinan terjadi dan akan terjadi dikarenakan adanya pelanggaran hukum oleh perusahaan',
            ],
        ];

        foreach ($data as $item) {
            RiskCategory::create($item);
        }
    }
}