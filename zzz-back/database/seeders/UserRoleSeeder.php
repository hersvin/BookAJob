<?php

namespace Database\Seeders;

use App\Models\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        UserRole::getQuery()->insert([
            ['user_role_title' => 'Worker', 'status' => '1'],
            ['user_role_title' => 'Booker', 'status' => '1'],
        ]);
    }
}
