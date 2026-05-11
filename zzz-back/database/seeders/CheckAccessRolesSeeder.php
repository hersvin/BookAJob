<?php

namespace Database\Seeders;

use App\Models\CheckAccessRoles;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CheckAccessRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CheckAccessRoles::getQuery()->insert([
            ['role_id' => '1', 'side_menu_bar_id' => '3'],
            ['role_id' => '1', 'side_menu_bar_id' => '2'],
            ['role_id' => '1 ', 'side_menu_bar_id' => '9'],
            ['role_id' => '2', 'side_menu_bar_id' => '1'],
            ['role_id' => '2', 'side_menu_bar_id' => '2'],
            ['role_id' => '2', 'side_menu_bar_id' => '9'],
        ]);
    }
}
