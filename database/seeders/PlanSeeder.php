<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Plan;


class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Plan::insert([
            ['name'=>'Free','price'=>0,'monthly_limit'=>100],
            ['name'=>'Pro','price'=>999,'monthly_limit'=>10000],
            ['name'=>'Enterprise','price'=>4999,'monthly_limit'=>null],
        ]);

    }
}
