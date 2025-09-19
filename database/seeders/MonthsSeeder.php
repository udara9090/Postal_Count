<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MonthsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $startDate = Carbon::parse('2025-01-25');
        $endDate = Carbon::parse('2045-12-25');

        while ($startDate <= $endDate) {
            DB::table('months')->insert([
                'month_name' => $startDate->format('Y-m-d'),
            ]);
            $startDate->addMonth(); // Move to the next month
        }
    }
}
