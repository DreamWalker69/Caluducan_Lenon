<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'CES Admin',
            'email' => 'admin@spup.edu.ph',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create Sample Students
        $students = [
            [
                'name' => 'Juan Dela Cruz',
                'email' => 'juan.delacruz@spup.edu.ph',
                'student_id' => '2024-00001',
                'course' => 'BSIT',
                'year_level' => '3rd Year',
            ],
            [
                'name' => 'Maria Santos',
                'email' => 'maria.santos@spup.edu.ph',
                'student_id' => '2024-00002',
                'course' => 'BSN',
                'year_level' => '2nd Year',
            ],
            [
                'name' => 'Pedro Reyes',
                'email' => 'pedro.reyes@spup.edu.ph',
                'student_id' => '2024-00003',
                'course' => 'BSBA',
                'year_level' => '4th Year',
            ],
            [
                'name' => 'Ana Garcia',
                'email' => 'ana.garcia@spup.edu.ph',
                'student_id' => '2024-00004',
                'course' => 'BSCS',
                'year_level' => '1st Year',
            ],
            [
                'name' => 'Jose Rizal',
                'email' => 'jose.rizal@spup.edu.ph',
                'student_id' => '2024-00005',
                'course' => 'BSED',
                'year_level' => '3rd Year',
            ],
        ];

        foreach ($students as $student) {
            User::create([
                'name' => $student['name'],
                'email' => $student['email'],
                'student_id' => $student['student_id'],
                'course' => $student['course'],
                'year_level' => $student['year_level'],
                'password' => Hash::make('password123'),
                'role' => 'student',
                'required_hours' => 60,
                'is_active' => true,
            ]);
        }

        // Create sample service records for Juan Dela Cruz
        $juan = User::where('email', 'juan.delacruz@spup.edu.ph')->first();
        
        $serviceRecords = [
            [
                'activity_name' => 'Tree Planting at Brgy. San Juan',
                'description' => 'Participated in the reforestation program organized by the environmental club.',
                'service_date' => now()->subDays(30),
                'hours_rendered' => 8,
                'location' => 'Brgy. San Juan, Tuguegarao City',
                'status' => 'verified',
                'verified_at' => now()->subDays(25),
            ],
            [
                'activity_name' => 'Medical Mission at Brgy. Linao',
                'description' => 'Assisted in the blood pressure monitoring and patient registration.',
                'service_date' => now()->subDays(20),
                'hours_rendered' => 6,
                'location' => 'Brgy. Linao East, Tuguegarao City',
                'status' => 'verified',
                'verified_at' => now()->subDays(18),
            ],
            [
                'activity_name' => 'Computer Literacy Program',
                'description' => 'Taught basic computer skills to out-of-school youth.',
                'service_date' => now()->subDays(10),
                'hours_rendered' => 4,
                'location' => 'SPUP Computer Lab',
                'status' => 'pending',
            ],
            [
                'activity_name' => 'Coastal Clean-up Drive',
                'description' => 'Beach cleaning activity at Cagayan coastline.',
                'service_date' => now()->subDays(5),
                'hours_rendered' => 5,
                'location' => 'Santa Ana, Cagayan',
                'status' => 'pending',
            ],
        ];

        foreach ($serviceRecords as $record) {
            $juan->serviceRecords()->create(array_merge($record, [
                'verified_by' => $record['status'] === 'verified' ? 1 : null,
            ]));
        }

        // Create sample records for Maria Santos
        $maria = User::where('email', 'maria.santos@spup.edu.ph')->first();
        $maria->serviceRecords()->create([
            'activity_name' => 'Health Education Seminar',
            'description' => 'Conducted health awareness talk at barangay hall.',
            'service_date' => now()->subDays(15),
            'hours_rendered' => 3,
            'location' => 'Brgy. Caggay, Tuguegarao City',
            'status' => 'pending',
        ]);

        echo "Database seeded successfully!\n";
        echo "Admin: admin@spup.edu.ph / password123\n";
        echo "Students: [name]@spup.edu.ph / password123\n";
    }
}
