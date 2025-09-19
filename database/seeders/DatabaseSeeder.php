<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        // $this->call(DpmgsSeeder::class);
        // $this->call(DivsuprtndsSeeder::class);
        // $this->call(DailyScheduleSeeder::class);
        $this->call(ItemsSeeder::class);
        // $this->call(MonthsSeeder::class);
        // $this->call(RevenueItems::class);
    }
}
