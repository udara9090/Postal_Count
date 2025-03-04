<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DpmgsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('dpmgs')->insert([
            [
                'dpmg_id' => 1,
                'dpmg_name' => 'Western (North) Province',
                'created_at' => Carbon::parse('2020-06-19 09:20:39'),
                'updated_at' => Carbon::parse('2020-06-19 09:20:39'),
            ],
            [
                'dpmg_id' => 2,
                'dpmg_name' => 'Southern Province',
                'created_at' => Carbon::parse('2020-06-19 09:20:39'),
                'updated_at' => Carbon::parse('2020-06-19 09:20:39'),
            ],
            [
                'dpmg_id' => 3,
                'dpmg_name' => 'Northern Province',
                'created_at' => Carbon::parse('2020-06-19 09:20:39'),
                'updated_at' => Carbon::parse('2020-06-19 09:20:39'),
            ],
            [
                'dpmg_id' => 4,
                'dpmg_name' => 'Central Province',
                'created_at' => Carbon::parse('2020-06-19 09:20:39'),
                'updated_at' => Carbon::parse('2020-06-19 09:20:39'),
            ],
            [
                'dpmg_id' => 5,
                'dpmg_name' => 'Sabaragamuwa Province',
                'created_at' => Carbon::parse('2020-06-19 09:20:39'),
                'updated_at' => Carbon::parse('2020-06-19 09:20:39'),
            ],
            [
                'dpmg_id' => 6,
                'dpmg_name' => 'Uva Province',
                'created_at' => Carbon::parse('2020-06-19 09:20:39'),
                'updated_at' => Carbon::parse('2020-06-19 09:20:39'),
            ],
            [
                'dpmg_id' => 7,
                'dpmg_name' => 'Eastern Province',
                'created_at' => Carbon::parse('2020-06-19 09:20:39'),
                'updated_at' => Carbon::parse('2020-06-19 09:20:39'),
            ],
            [
                'dpmg_id' => 8,
                'dpmg_name' => 'North Central Province',
                'created_at' => Carbon::parse('2020-06-19 09:20:39'),
                'updated_at' => Carbon::parse('2020-06-19 09:20:39'),
            ],
            [
                'dpmg_id' => 9,
                'dpmg_name' => 'North Western Province',
                'created_at' => Carbon::parse('2020-06-19 09:20:39'),
                'updated_at' => Carbon::parse('2020-06-19 09:20:39'),
            ],
            [
                'dpmg_id' => 10,
                'dpmg_name' => 'Western (South) Province',
                'created_at' => Carbon::parse('2020-06-19 09:20:39'),
                'updated_at' => Carbon::parse('2020-06-19 09:20:39'),
            ],
            [
                'dpmg_id' => 11,
                'dpmg_name' => 'DPMG HQ',
                'created_at' => null,
                'updated_at' => null,
            ],
            [
                'dpmg_id' => 12,
                'dpmg_name' => 'DPMG CME',
                'created_at' => null,
                'updated_at' => null,
            ],
        ]);
    }
}
