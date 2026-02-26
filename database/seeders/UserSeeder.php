<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genders = ['male', 'female', 'other'];

        $companies = [
            'Tech Solutions Inc',
            'Digital Innovations Ltd',
            'Global Systems Corp',
            'Cloud Services LLC',
            'Data Analytics Group',
            'Software Dynamics',
            'Innovation Hub',
            'Future Tech Solutions',
            'Smart Systems Ltd',
            'Enterprise Solutions',
        ];

        $firstNames = [
            'John', 'Jane', 'Michael', 'Sarah', 'David', 'Emily', 'Robert', 'Jessica',
            'William', 'Ashley', 'James', 'Amanda', 'Christopher', 'Melissa', 'Daniel',
            'Michelle', 'Matthew', 'Kimberly', 'Anthony', 'Amy', 'Mark', 'Angela',
            'Donald', 'Stephanie', 'Steven', 'Nicole', 'Paul', 'Elizabeth', 'Andrew',
            'Samantha', 'Joshua', 'Rebecca', 'Kenneth', 'Laura', 'Kevin', 'Donna'
        ];

        $lastNames = [
            'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis',
            'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Wilson', 'Anderson', 'Thomas',
            'Taylor', 'Moore', 'Jackson', 'Martin', 'Lee', 'Thompson', 'White', 'Harris',
            'Sanchez', 'Clark', 'Ramirez', 'Lewis', 'Robinson', 'Walker', 'Young', 'Allen',
            'King', 'Wright', 'Scott', 'Torres', 'Nguyen'
        ];

        $addresses = [
            '123 Main Street, New York, NY 10001',
            '456 Oak Avenue, Los Angeles, CA 90001',
            '789 Pine Road, Chicago, IL 60601',
            '321 Elm Street, Houston, TX 77001',
            '654 Maple Drive, Phoenix, AZ 85001',
            '987 Cedar Lane, Philadelphia, PA 19101',
            '147 Birch Court, San Antonio, TX 78201',
            '258 Spruce Way, San Diego, CA 92101',
            '369 Willow Street, Dallas, TX 75201',
            '741 Cherry Avenue, San Jose, CA 95101',
        ];

        for ($i = 1; $i <= 30; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $name = $firstName . ' ' . $lastName;
            $email = strtolower($firstName . '.' . $lastName . $i . '@example.com');
            $phoneNumber = '+1' . rand(2000000000, 9999999999);
            $employeeId = 'EMP' . str_pad($i, 5, '0', STR_PAD_LEFT);
            
            User::create([
                'employee_id' => $employeeId,
                'name' => $name,
                'email' => $email,
                'phone_number' => $phoneNumber,
                'address' => $addresses[array_rand($addresses)],
                'company_name' => $companies[array_rand($companies)],
                'joining_date' => Carbon::now()->subDays(rand(1, 1000)),
                'is_active' => rand(0, 1) === 1,
                'rating' => rand(1, 10),
                'gender' => $genders[array_rand($genders)],
                'password' => Hash::make('password'),
            ]);
        }
    }
}
