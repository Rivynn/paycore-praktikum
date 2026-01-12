<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = [
            [
                'name' => 'System Analyst',
                'base_salary' => 7777777,
                'position_allowance' => 555555,
                'meal_allowance' => 44444,
            ],
            [
                'name' => 'Project Manager',
                'base_salary' => 2300000,
                'position_allowance' => 450000,
                'meal_allowance' => 38000,
            ],
            [
                'name' => 'Senior Programmer',
                'base_salary' => 2200000,
                'position_allowance' => 400000,
                'meal_allowance' => 36000,
            ],
            [
                'name' => 'Junior Programmer',
                'base_salary' => 2100000,
                'position_allowance' => 350000,
                'meal_allowance' => 34000,
            ],
            [
                'name' => 'Magang',
                'base_salary' => 1000000,
                'position_allowance' => 100000,
                'meal_allowance' => 20000,
            ],
        ];

        foreach ($positions as $position) {
            Position::updateOrCreate(
                ['name' => $position['name']], // biar aman kalau di-seed ulang
                $position
            );
        }
    }
}
