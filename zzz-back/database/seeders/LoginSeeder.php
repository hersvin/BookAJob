<?php

namespace Database\Seeders;

use App\Models\RegisteredWorkerUsers;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LoginSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $userAdmin = new User();
        $userAdmin->username        = 'admin';
        $userAdmin->password        = Hash::make('zipzapzervezervice');
        $userAdmin->first_name = $faker->firstName;
        $userAdmin->middle_name = $faker->lastName;
        $userAdmin->last_name = $faker->lastName;
        $userAdmin->suffix = $faker->suffix;
        $userAdmin->gender = $faker->randomElement(['male', 'female', 'others']); // Randomly select gender
        $userAdmin->date_of_birth = $faker->dateTimeBetween('-50 years', '-18 years')->format('Y-m-d'); // Random date of birth between 18 and 70 years ago
        $userAdmin->email = $faker->safeEmail;
        $userAdmin->contact_number = $faker->phoneNumber;
        $userAdmin->city_address = $faker->city;
        $userAdmin->street_address = $faker->streetAddress;
        $userAdmin->status = 0;
        $userAdmin->user_role = 0;
        $userAdmin->isAdmin = 1;
        $userAdmin->isVerified = 1;
        $userAdmin->created_at = now(); // Set the creation date
        $userAdmin->updated_at = now(); // Set the update date
        $userAdmin->save();
    }
}
