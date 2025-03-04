<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivsuprtndsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('divsuprtnds')->insert([
            ['divsuprtnd_id' => 1, 'divsuprtnd_name' => 'Colombo North', 'dpmg_id' => 10, 'regact_id' => 1, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 2, 'divsuprtnd_name' => 'Colombo South', 'dpmg_id' => 10, 'regact_id' => 1, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 3, 'divsuprtnd_name' => 'Gampaha South', 'dpmg_id' => 1, 'regact_id' => 2, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 4, 'divsuprtnd_name' => 'Gampaha North', 'dpmg_id' => 1, 'regact_id' => 2, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 5, 'divsuprtnd_name' => 'Kalutara', 'dpmg_id' => 10, 'regact_id' => 3, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 6, 'divsuprtnd_name' => 'Kandy South', 'dpmg_id' => 4, 'regact_id' => 4, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 7, 'divsuprtnd_name' => 'Kandy North', 'dpmg_id' => 4, 'regact_id' => 4, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 8, 'divsuprtnd_name' => 'Matale', 'dpmg_id' => 4, 'regact_id' => 4, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 9, 'divsuprtnd_name' => 'Nuwara Eliya', 'dpmg_id' => 4, 'regact_id' => 4, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 10, 'divsuprtnd_name' => 'Kegalle', 'dpmg_id' => 5, 'regact_id' => 5, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 11, 'divsuprtnd_name' => 'Ratnapura', 'dpmg_id' => 5, 'regact_id' => 6, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 12, 'divsuprtnd_name' => 'Badulla', 'dpmg_id' => 6, 'regact_id' => 7, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 13, 'divsuprtnd_name' => 'Monaragala', 'dpmg_id' => 6, 'regact_id' => 7, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 14, 'divsuprtnd_name' => 'Kurunegala North', 'dpmg_id' => 9, 'regact_id' => 8, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 15, 'divsuprtnd_name' => 'Kurunegala South', 'dpmg_id' => 9, 'regact_id' => 8, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 16, 'divsuprtnd_name' => 'Puttalam', 'dpmg_id' => 9, 'regact_id' => 9, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 17, 'divsuprtnd_name' => 'Galle', 'dpmg_id' => 2, 'regact_id' => 10, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 18, 'divsuprtnd_name' => 'Matara', 'dpmg_id' => 2, 'regact_id' => 11, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 19, 'divsuprtnd_name' => 'Hambantota', 'dpmg_id' => 2, 'regact_id' => 11, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 20, 'divsuprtnd_name' => 'Anuradhapura', 'dpmg_id' => 8, 'regact_id' => 12, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 21, 'divsuprtnd_name' => 'Polonnaruwa', 'dpmg_id' => 8, 'regact_id' => 12, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 22, 'divsuprtnd_name' => 'Jaffna', 'dpmg_id' => 3, 'regact_id' => 13, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 23, 'divsuprtnd_name' => 'Kilinochchi', 'dpmg_id' => 3, 'regact_id' => 13, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 24, 'divsuprtnd_name' => 'Mannar', 'dpmg_id' => 3, 'regact_id' => 13, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 25, 'divsuprtnd_name' => 'Vavuniya', 'dpmg_id' => 3, 'regact_id' => 13, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 26, 'divsuprtnd_name' => 'Mullativu', 'dpmg_id' => 3, 'regact_id' => 13, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 27, 'divsuprtnd_name' => 'Ampara', 'dpmg_id' => 7, 'regact_id' => 14, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 28, 'divsuprtnd_name' => 'Batticaloa', 'dpmg_id' => 7, 'regact_id' => 14, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 29, 'divsuprtnd_name' => 'Trincomalee', 'dpmg_id' => 7, 'regact_id' => 14, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 30, 'divsuprtnd_name' => 'Akkaraipattu', 'dpmg_id' => 7, 'regact_id' => 14, 'created_at' => '2020-06-19 14:50:26', 'updated_at' => '2020-06-19 14:50:26'],
            ['divsuprtnd_id' => 31, 'divsuprtnd_name' => 'CME', 'dpmg_id' => 10, 'regact_id' => 15, 'created_at' => '2024-08-25 16:09:19', 'updated_at' => '2024-08-25 16:09:19'],
        ]);
    }
}
