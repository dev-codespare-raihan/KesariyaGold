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
            [
                'name' => 'Executive',
                'target_volume' => 300000,
                'monthly_income' => 1500,
            ],
            [
                'name' => 'Senior Executive',
                'target_volume' => 600000,
                'monthly_income' => 2500,
            ],
            [
                'name' => 'Team Leader',
                'target_volume' => 1200000,
                'monthly_income' => 5500,
            ],
            [
                'name' => 'Senior Team Leader',
                'target_volume' => 2500000,
                'monthly_income' => 11000,
            ],
            [
                'name' => 'Manager',
                'target_volume' => 5000000,
                'monthly_income' => 22000,
            ],
            [
                'name' => 'Senior Manager',
                'target_volume' => 10000000,
                'monthly_income' => 42000,
            ],
            [
                'name' => 'Bronze Director',
                'target_volume' => 30000000,
                'monthly_income' => 80000,
            ],
            [
                'name' => 'Silver Director',
                'target_volume' => 50000000,
                'monthly_income' => 155000,
            ],
            [
                'name' => 'Gold Director',
                'target_volume' => 100000000,
                'monthly_income' => 200000,
            ],
            [
                'name' => 'Diamond Director',
                'target_volume' => 200000000,
                'monthly_income' => 350000,
            ],
            [
                'name' => 'Ruby Director',
                'target_volume' => 500000000,
                'monthly_income' => 600000,
            ],
            [
                'name' => 'Crown Director',
                'target_volume' => 1000000000,
                'monthly_income' => 1000000,
            ],
            [
                'name' => 'Star Director',
                'target_volume' => 2000000000,
                'monthly_income' => 1500000,
            ],
        ];

        foreach ($ranks as $rank) {
            SalaryRank::updateOrCreate(['name' => $rank['name']], [
                'target_volume' => $rank['target_volume'],
                'monthly_income' => $rank['monthly_income'],
                'payout_duration_months' => 9
            ]);
        }
    }
}
