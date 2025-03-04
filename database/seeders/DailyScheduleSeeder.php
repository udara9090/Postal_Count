<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DailyScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('daily_schedule')->insert([
            [
                'daily_schedule_id' => 1,
                'Date' => '2025-01-20',
                'Month' => '2024-12-25',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'daily_schedule_id' => 2,
                'Date' => '2025-02-18',
                'Month' => '2024-01-25',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'daily_schedule_id' => 3,
                'Date' => '2025-03-12',
                'Month' => '2025-02-25',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'daily_schedule_id' => 4,
                'Date' => '2025-04-03',
                'Month' => '2025-03-25',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'daily_schedule_id' => 5,
                'Date' => '2025-05-09',
                'Month' => '2025-04-25',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'daily_schedule_id' => 6,
                'Date' => '2025-06-14',
                'Month' => '2025-05-25',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'daily_schedule_id' => 7,
                'Date' => '2025-07-19',
                'Month' => '2025-06-25',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'daily_schedule_id' => 8,
                'Date' => '2025-08-29',
                'Month' => '2025-07-25',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'daily_schedule_id' => 9,
                'Date' => '2025-09-25',
                'Month' => '2025-08-25',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'daily_schedule_id' => 10,
                'Date' => '2025-10-15',
                'Month' => '2025-09-25',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'daily_schedule_id' => 11,
                'Date' => '2025-11-11',
                'Month' => '2025-10-25',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'daily_schedule_id' => 12,
                'Date' => '2025-12-01',
                'Month' => '2025-11-25',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
