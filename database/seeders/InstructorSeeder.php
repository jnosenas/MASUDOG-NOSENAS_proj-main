<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Instructor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InstructorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample instructor data
        $instructors = [
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@fitclub.com',
                'phone_number' => '9171234567',
                'password' => 'password123',
                'bio' => 'Certified personal trainer with over 8 years of experience in functional fitness and strength training. I specialize in helping clients achieve their fitness goals through personalized workout programs.',
                'experience_years' => '8 years',
                'specializations' => ['Strength Training', 'Functional Fitness', 'Weight Loss', 'Bodybuilding'],
                'certification' => 'NASM Certified Personal Trainer',
                'available_days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'available_start_time' => '08:00',
                'available_end_time' => '18:00',
                'hourly_rate' => 1500.00,
                'is_available' => true,
                'achievements' => '• NASM Certified Personal Trainer\n• CPR/AED Certified\n• Featured in Fitness Magazine\n• Trained over 200+ clients successfully',
                'contact_info' => 'sarah@fitclub.com | +63 917 123 4567',
            ],
            [
                'name' => 'Michael Chen',
                'email' => 'michael.chen@fitclub.com',
                'phone_number' => '9172345678',
                'password' => 'password123',
                'bio' => 'Former competitive athlete turned fitness instructor. I focus on athletic performance training, agility, and sports-specific conditioning to help athletes reach their peak performance.',
                'experience_years' => '6 years',
                'specializations' => ['Athletic Performance', 'Agility Training', 'Sports Conditioning', 'HIIT'],
                'certification' => 'ACSM Certified Exercise Physiologist',
                'available_days' => ['Monday', 'Wednesday', 'Friday', 'Saturday', 'Sunday'],
                'available_start_time' => '06:00',
                'available_end_time' => '20:00',
                'hourly_rate' => 1800.00,
                'is_available' => true,
                'achievements' => '• Former National Track & Field Athlete\n• ACSM Certified Exercise Physiologist\n• Sports Performance Specialist\n• Worked with professional athletes',
                'contact_info' => 'michael@fitclub.com | +63 917 234 5678',
            ],
            [
                'name' => 'Emma Rodriguez',
                'email' => 'emma.rodriguez@fitclub.com',
                'phone_number' => '9173456789',
                'password' => 'password123',
                'bio' => 'Yoga and mindfulness instructor with a holistic approach to fitness. I believe in the mind-body connection and help clients achieve balance through yoga, meditation, and stress management.',
                'experience_years' => '10 years',
                'specializations' => ['Yoga', 'Meditation', 'Pilates', 'Mindfulness', 'Flexibility'],
                'certification' => 'RYT-500 Yoga Alliance Certified',
                'available_days' => ['Tuesday', 'Thursday', 'Saturday', 'Sunday'],
                'available_start_time' => '07:00',
                'available_end_time' => '17:00',
                'hourly_rate' => 1200.00,
                'is_available' => true,
                'achievements' => '• RYT-500 Yoga Alliance Certified\n• Certified Meditation Instructor\n• Pilates Mat Certification\n• Taught at wellness retreats internationally',
                'contact_info' => 'emma@fitclub.com | +63 917 345 6789',
            ],
            [
                'name' => 'David Kim',
                'email' => 'david.kim@fitclub.com',
                'phone_number' => '9174567890',
                'password' => 'password123',
                'bio' => 'Nutrition and weight management specialist. I combine fitness training with comprehensive nutrition planning to help clients achieve sustainable weight loss and overall health improvement.',
                'experience_years' => '7 years',
                'specializations' => ['Weight Loss', 'Nutrition Coaching', 'Metabolic Training', 'Cardio Fitness'],
                'certification' => 'ACE Certified Health Coach',
                'available_days' => ['Monday', 'Tuesday', 'Thursday', 'Friday'],
                'available_start_time' => '09:00',
                'available_end_time' => '19:00',
                'hourly_rate' => 1600.00,
                'is_available' => false,
                'achievements' => '• ACE Certified Health Coach\n• Precision Nutrition Level 1\n• Weight Management Specialist\n• Helped 150+ clients lose weight successfully',
                'contact_info' => 'david@fitclub.com | +63 917 456 7890',
            ],
            [
                'name' => 'Lisa Thompson',
                'email' => 'lisa.thompson@fitclub.com',
                'phone_number' => '9175678901',
                'password' => 'password123',
                'bio' => 'Senior fitness specialist focused on rehabilitation and corrective exercise. I help clients recover from injuries and improve movement patterns for better quality of life.',
                'experience_years' => '12 years',
                'specializations' => ['Rehabilitation', 'Corrective Exercise', 'Senior Fitness', 'Postural Correction'],
                'certification' => 'Physical Therapy Assistant License',
                'available_days' => ['Monday', 'Wednesday', 'Friday', 'Saturday'],
                'available_start_time' => '10:00',
                'available_end_time' => '16:00',
                'hourly_rate' => 2000.00,
                'is_available' => true,
                'achievements' => '• Licensed Physical Therapy Assistant\n• FMS (Functional Movement Screen) Certified\n• Corrective Exercise Specialist\n• 15+ years in rehabilitation fitness',
                'contact_info' => 'lisa@fitclub.com | +63 917 567 8901',
            ],
        ];

        foreach ($instructors as $instructorData) {
            // Create user first
            $user = User::create([
                'name' => $instructorData['name'],
                'email' => $instructorData['email'],
                'phone_number' => $instructorData['phone_number'],
                'password' => Hash::make($instructorData['password']),
                'role' => 'instructor',
                'is_active' => true,
            ]);

            // Create instructor record (this will handle profile creation if needed)
            $instructor = $user->instructor()->create([
                'bio' => $instructorData['bio'],
                'experience_years' => $instructorData['experience_years'],
                'specializations' => json_encode($instructorData['specializations']),
                'certification' => $instructorData['certification'],
                'available_days' => json_encode($instructorData['available_days']),
                'available_start_time' => $instructorData['available_start_time'],
                'available_end_time' => $instructorData['available_end_time'],
                'hourly_rate' => $instructorData['hourly_rate'],
                'is_available' => $instructorData['is_available'],
                'achievements' => $instructorData['achievements'],
                'contact_info' => $instructorData['contact_info'],
            ]);
        }

        // Create some additional random instructors
        User::factory()->count(5)->instructor()->create()->each(function ($user) {
            // Create instructor with random data
            $user->instructor()->create([
                'bio' => fake()->optional()->paragraph(),
                'experience_years' => fake()->numberBetween(2, 15) . ' years',
                'specializations' => json_encode(fake()->randomElements([
                    'Strength Training', 'Cardio', 'Yoga', 'Pilates', 'HIIT', 'CrossFit', 
                    'Bodybuilding', 'Weight Loss', 'Athletic Performance', 'Rehabilitation'
                ], fake()->numberBetween(2, 4))),
                'certification' => fake()->optional()->sentence(),
                'available_days' => json_encode(fake()->randomElements([
                    'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'
                ], fake()->numberBetween(3, 6))),
                'available_start_time' => fake()->time('H:i', '06:00'),
                'available_end_time' => fake()->time('H:i', '20:00'),
                'hourly_rate' => fake()->randomFloat(2, 800, 2500),
                'is_available' => fake()->boolean(80), // 80% chance of being available
                'achievements' => fake()->optional()->text(200),
                'contact_info' => fake()->optional()->email() . ' | ' . fake()->optional()->phoneNumber(),
            ]);
        });

        $this->command->info('Instructors seeded successfully!');
        $this->command->info('Created ' . (count($instructors) + 5) . ' instructors.');
    }
}