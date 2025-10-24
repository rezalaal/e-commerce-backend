<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'admin User',
            'email' => 'admin@local.tld',
            'password' => bcrypt('admin')
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@local.tld',
            'password' => bcrypt('test')
        ]);

        $this->call([
            AdvertiesSeeder::class,
            SettingSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class
        ]);
    }
}
