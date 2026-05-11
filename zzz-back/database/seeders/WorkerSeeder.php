<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\RegisteredWorkerUsers;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class WorkerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $faker = Faker::create();

        for ($i = 0; $i < 3; $i++) {
            $user = User::create([
                'username' => $faker->userName,
                'password' => Hash::make('worker'),
                'first_name' => $faker->firstName,
                'middle_name' => $faker->lastName,
                'last_name' => $faker->lastName,
                'suffix' => $faker->suffix,
                'gender' => $faker->randomElement(['male', 'female', 'others']),
                'date_of_birth' => $faker->dateTimeBetween('-50 years', '-18 years')->format('Y-m-d'),
                'email' => $faker->safeEmail,
                'contact_number' => $faker->phoneNumber,
                'city_address' => $faker->city,
                'street_address' => $faker->streetAddress,
                'user_role' => 1,
                'status' => 0,
                'isAdmin' => 0,
                'isVerified' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            RegisteredWorkerUsers::create([
                'registration_id' => $user->id,
            ]);
        }
    }
}
