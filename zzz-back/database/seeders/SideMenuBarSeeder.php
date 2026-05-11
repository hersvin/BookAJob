<?php

namespace Database\Seeders;

use App\Models\SideMenuBar;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SideMenuBarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SideMenuBar::getQuery()->insert([

            // ['code' => 'DB', 'menu_bar_desc' => 'Dashboard', 'icon' => 'mdi-view-dashboard', 'type_title' => 'general', 'router_link_name' => 'dashboard_name'],
            ['code' => 'BKRS', 'menu_bar_desc' => 'Booker Space ', 'icon' => 'mdi-server', 'type_title' => 'general', 'router_link_name' => 'bookerstorage'],
            ['code' => 'BKNG', 'menu_bar_desc' => 'Bookings', 'icon' => 'mdi-map-marker-account', 'type_title' => 'general', 'router_link_name' => 'booking'],
            ['code' => 'WRKR', 'menu_bar_desc' => 'Worker Space', 'icon' => 'mdi-server', 'type_title' => 'general', 'router_link_name' => 'workerspace'],
            ['code' => 'MNTR', 'menu_bar_desc' => 'Monitoring', 'icon' => 'mdi-view-dashboard', 'type_title' => 'admin', 'router_link_name' => 'monitoring'],
            ['code' => 'RTNG', 'menu_bar_desc' => 'Ratings', 'icon' => 'mdi-star-circle', 'type_title' => 'admin', 'router_link_name' => 'rating'],
            ['code' => 'WRKRL', 'menu_bar_desc' => 'Worker Lists', 'icon' => 'mdi-account-group', 'type_title' => 'admin', 'router_link_name' => 'workerlist'],
            ['code' => 'RPRT', 'menu_bar_desc' => 'Reports', 'icon' => 'mdi-exclamation-thick', 'type_title' => 'admin', 'router_link_name' => 'reports'],
            ['code' => 'WRKRC', 'menu_bar_desc' => 'Worker Credentials Verification', 'icon' => 'mdi-seal', 'type_title' => 'admin', 'router_link_name' => 'verification'],
            ['code' => 'HSTRY', 'menu_bar_desc' => 'Booking History', 'icon' => 'mdi-history', 'type_title' => 'general', 'router_link_name' => 'history'],
        ]);
    }
}