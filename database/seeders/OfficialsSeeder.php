<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Official;
use App\Models\RunningOfficial;
use App\Models\RunningSK;

class OfficialsSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Seed Current Officials: 1 Captain and 7 Kagawads
        Official::create([
            'fname' => 'Juan',
            'middle_initial' => 'D',
            'lname' => 'Dela Cruz',
            'position' => 'Barangay Captain',
            'age' => 45,
            'address' => '123 Barangay Street, Sample City',
            'gender' => 'Male',
            'birthdate' => '1979-05-15',
            'platform' => ['Improve community safety', 'Promote education'],
            'credentials' => ['Barangay Clearance', 'Police Clearance'],
            'email' => 'captain@example.com',
            'phone' => '09123456789',
            'photo' => null,
        ]);

        for ($i = 1; $i <= 7; $i++) {
            Official::create([
                'fname' => 'Kagawad' . $i,
                'middle_initial' => 'K',
                'lname' => 'Official' . $i,
                'position' => 'Barangay Kagawad',
                'age' => 35 + $i,
                'address' => $i . ' Kagawad Avenue, Sample City',
                'gender' => $i % 2 == 0 ? 'Female' : 'Male',
                'birthdate' => (1989 - $i) . '-03-10',
                'platform' => ['Support local businesses', 'Environmental protection'],
                'credentials' => ['Voters ID', 'Barangay Certificate'],
                'email' => 'kagawad' . $i . '@example.com',
                'phone' => '0912345678' . $i,
                'photo' => null,
            ]);
        }

        // Seed Running Officials: 1 Captain and 7 Kagawads
        RunningOfficial::create([
            'fname' => 'Juan',
            'middle_initial' => 'D',
            'lname' => 'Dela Cruz',
            'position' => 'Barangay Captain',
            'age' => 45,
            'address' => '123 Barangay Street, Sample City',
            'gender' => 'Male',
            'birthdate' => '1979-05-15',
            'platform' => ['Improve community safety', 'Promote education'],
            'credentials' => ['Barangay Clearance', 'Police Clearance'],
            'email' => 'captain@example.com',
            'phone' => '09123456789',
            'photo' => null,
        ]);

        for ($i = 1; $i <= 7; $i++) {
            RunningOfficial::create([
                'fname' => 'Kagawad' . $i,
                'middle_initial' => 'K',
                'lname' => 'Official' . $i,
                'position' => 'Barangay Kagawad',
                'age' => 35 + $i,
                'address' => $i . ' Kagawad Avenue, Sample City',
                'gender' => $i % 2 == 0 ? 'Female' : 'Male',
                'birthdate' => (1989 - $i) . '-03-10',
                'platform' => ['Support local businesses', 'Environmental protection'],
                'credentials' => ['Voters ID', 'Barangay Certificate'],
                'email' => 'kagawad' . $i . '@example.com',
                'phone' => '0912345678' . $i,
                'photo' => null,
            ]);
        }

        // Seed Running SK: 1 Chairperson and 7 Kagawads
        RunningSK::create([
            'fname' => 'Maria',
            'middle_initial' => 'S',
            'lname' => 'Santos',
            'position' => 'Sk Chairperson',
            'age' => 28,
            'address' => '456 SK Street, Sample City',
            'gender' => 'Female',
            'birthdate' => '1996-08-20',
            'platform' => ['Youth empowerment', 'Community sports'],
            'credentials' => ['SK Certificate', 'Birth Certificate'],
            'email' => 'chairperson@example.com',
            'phone' => '09198765432',
            'photo' => null,
        ]);

        for ($i = 1; $i <= 7; $i++) {
            RunningSK::create([
                'fname' => 'SK Kagawad' . $i,
                'middle_initial' => 'S',
                'lname' => 'Youth' . $i,
                'position' => 'SK Kagawad',
                'age' => 20 + $i,
                'address' => $i . ' Youth Lane, Sample City',
                'gender' => $i % 2 == 0 ? 'Male' : 'Female',
                'birthdate' => (2004 - $i) . '-07-15',
                'platform' => ['Education for youth', 'Anti-drug campaign'],
                'credentials' => ['School ID', 'SK Membership'],
                'email' => 'skkagawad' . $i . '@example.com',
                'phone' => '0918765432' . $i,
                'photo' => null,
            ]);
        }

        $this->command->info('Officials seeded successfully!');
    }
}
