<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\LoginSeeder;
use Database\Seeders\CheckAccessRolesSeeder;
use Database\Seeders\WorkSeeder;
use Database\Seeders\BookerSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            LoginSeeder::class,
            CheckAccessRolesSeeder::class,
            SideMenuBarSeeder::class,
            UserRoleSeeder::class,
            WorkSeeder::class,
            ReportTemplateSeeder::class,
            RatingsTemplateSeeder::class,
            WorkerSeeder::class,
            BookerSeeder::class,
        ]);
    }
}
