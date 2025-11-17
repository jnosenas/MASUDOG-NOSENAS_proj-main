<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign key checks for SQLite
        DB::statement('PRAGMA foreign_keys = OFF');
        
        // Clean existing data in reverse order of dependencies (only if tables exist)
        try { DB::table('instructors')->truncate(); } catch (\Exception $e) {}
        try { DB::table('user_progress')->truncate(); } catch (\Exception $e) {}
        try { DB::table('program_enrollments')->truncate(); } catch (\Exception $e) {}
        try { DB::table('workout_logs')->truncate(); } catch (\Exception $e) {}
        try { DB::table('body_measurements')->truncate(); } catch (\Exception $e) {}
        try { DB::table('user_subscriptions')->truncate(); } catch (\Exception $e) {}
        try { DB::table('payment_transactions')->truncate(); } catch (\Exception $e) {}
        try { DB::table('training_programs')->truncate(); } catch (\Exception $e) {}
        try { DB::table('exercises')->truncate(); } catch (\Exception $e) {}
        try { DB::table('user_profiles')->truncate(); } catch (\Exception $e) {}
        try { DB::table('subscription_plans')->truncate(); } catch (\Exception $e) {}
        try { DB::table('users')->truncate(); } catch (\Exception $e) {}
        
        // Re-enable foreign key checks
        DB::statement('PRAGMA foreign_keys = ON');

        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@fitclub.com',
            'phone_number' => '1234567890',
            'password' => 'admin123',
            'role' => 'admin',
            'is_active' => true,
        ]);
        
        $this->call(SubscriptionPlanSeeder::class);
        $this->call(TrainingProgramSeeder::class);
        $this->call(BeginnerExercisesSeeder::class);
        $this->call(IntermediateExerciseSeeder::class);
        $this->call(ExpertExercisesSeeder::class);
        $this->call(InstructorSeeder::class);
        
    }
}
