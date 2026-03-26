<?php

namespace Database\Seeders;

use App\Models\SalaryRank;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SalaryRankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ranks = [
            ['name' => 'Field Associates',          'target_volume' => 500000,         'monthly_income' => 3500],     // 5 Lakh
            ['name' => 'Business Executive',        'target_volume' => 800000,         'monthly_income' => 4000],     // 8 Lakh
            ['name' => 'Senior Business Executive', 'target_volume' => 1500000,        'monthly_income' => 7000],     // 15 Lakh
            ['name' => 'Development Manager',       'target_volume' => 2500000,        'monthly_income' => 11000],    // 25 Lakh
            ['name' => 'Senior Development Manager','target_volume' => 4000000,        'monthly_income' => 18000],    // 40 Lakh
            ['name' => 'Relationship Manager',      'target_volume' => 7000000,        'monthly_income' => 28500],    // 70 Lakh
            ['name' => 'Senior Relationship Manager','target_volume' => 15000000,       'monthly_income' => 40000],    // 1.5 Cr
            ['name' => 'Cluster Manager',           'target_volume' => 40000000,       'monthly_income' => 90000],    // 4 Cr
            ['name' => 'Cluster Head',              'target_volume' => 100000000,      'monthly_income' => 165000],   // 10 Cr
            ['name' => 'Regional Manager',          'target_volume' => 300000000,      'monthly_income' => 425000],   // 30 Cr
            ['name' => 'Zonal Manager',             'target_volume' => 500000000,      'monthly_income' => 850000],   // 50 Cr
            ['name' => 'Zonal Head',                'target_volume' => 1000000000,     'monthly_income' => 1500000],  // 100 Cr
        ];

        foreach ($ranks as $rank) {
            SalaryRank::updateOrCreate(['name' => $rank['name']], [
                'target_volume' => $rank['target_volume'],
                'monthly_income' => $rank['monthly_income'],
                'payout_duration_months' => 12
            ]);
        }
    }
}
