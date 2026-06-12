<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            BeritaSeeder::class,
            OutputLulusanSeeder::class,
            AlasanSeeder::class,
            AlasanBannerSeeder::class,
            DosenSeeder::class,
            PlpAdminSeeder::class,
        ]);
    }
}
