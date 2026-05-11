<?php

namespace Database\Seeders;

use App\Models\FieldofWork;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FieldofWork::getQuery()->insert([
            ['work_category' => 'Construction Industry', 'work_description' => 'The construction sector includes designing, creating/building, and maintaining the domestic and government-owned infrastructure. It is important to note that construction is a complex process that includes the involvement of other disciplines such as engineering and logistics.'],
            ['work_category' => 'Transport Industry', 'work_description' => 'Even the industries are further classified according to their role or importance in an economy; the transport industry is one of the largest business industries in the world. The primary objective of the transportation industry is the movement or transportation of goods, humans, and animals.'],
            ['work_category' => 'Computer Industry', 'work_description' => 'The IT sector includes corporations or enterprises that deal in manufacturing or developing everything related to computers, such as software, applications, operating systems, databases, and anything that is related to computers.'],
            ['work_category' => 'Education Industry', 'work_description' => 'Just like other business sectors, the education industry has been revolutionized with the advent of technology. Educational institutes are shifting to digital channels (e-learning), using the internet as a medium of communication.'],
            ['work_category' => 'Healthcare Industry', 'work_description' => 'The healthcare sector is a conglomeration of various sectors that provide therapeutic, diagnostic, curative, and preventive care.'],
            ['work_category' => 'Food Industry', 'work_description' => 'The food sector is a conglomeration of numerous businesses that work together and are responsible for supplying food to the population.'],
            ['work_category' => 'Media Industry', 'work_description' => 'The media industry is a network of businesses that create, distribute, and monetize content. The content can be of various types, formats, and platforms, such as news, entertainment, social media, television, radio, newspapers, films, video games, and music'],
            ['work_category' => 'Electronics Industry', 'work_description' => 'The electronics industry is one of the biggest industries that has been growing at an unprecedented rate. Producing, selling, and marketing electronics and electrical products, especially consumer electronics, are all part of the electronic industry.'],
            ['work_category' => 'Hospitality Industry', 'work_description' => 'The hospitality sector encompasses a wide range of service-related subcategories. Event organizing, food, lodging, transportation, travel, amusement parks, beauty centers, gyms, etc., are all the services that fall under the category of this industry.'],
            ['work_category' => 'Professional Industry', 'work_description' => 'Professional services are occupations in the service sector requiring special training in the arts or sciences, such as architects, accountants, engineers, doctors, lawyers, and teachers'],
        ]);
    }
}
