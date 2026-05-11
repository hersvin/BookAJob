<?php

namespace Database\Seeders;

use App\Models\RatingTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RatingsTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RatingTemplate::getQuery()->insert([
            ['rating_category' => 'Speed of Service', 'rating_description' => 'Rate how quickly the service was provided, from initial contact to completion.'],
            ['rating_category' => 'Accuracy', 'rating_description' => 'Evaluate the accuracy of the service provided, including attention to detail and precision.'],
            ['rating_category' => 'Communication Skills', 'rating_description' => "Assess the service provider's ability to communicate effectively, whether orally or in writing."],
            ['rating_category' => 'Professionalism', 'rating_description' => 'Rate the professionalism exhibited by the service provider, including demeanor and appearance.'],
            ['rating_category' => 'Problem-Solving Skills', 'rating_description' => "Evaluate the service provider's ability to identify and resolve issues efficiently."],
            ['rating_category' => 'Attentiveness', 'rating_description' => 'Assess how attentive the service provider was to your needs and concerns.'],
            ['rating_category' => 'Friendliness/Courtesy', 'rating_description' => 'Rate the friendliness and courtesy demonstrated by the service provider.'],
            ['rating_category' => 'Knowledge/Expertise', 'rating_description' => "Evaluate the service provider's level of knowledge and expertise in their field."],
            ['rating_category' => 'Reliability/Dependability', 'rating_description' => 'Assess how reliable and dependable the service provider was in fulfilling their obligations.'],
            ['rating_category' => 'Others', 'rating_description' => 'The "Others" rating category provides flexibility for users to evaluate service aspects or qualities that may not be covered by predefined criteria.'],
        ]);
    }
}
