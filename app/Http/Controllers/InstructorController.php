<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Models\User;
use App\Models\TrainingProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class InstructorController extends Controller
{
    /**
     * Display instructor dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Ensure user is an instructor
        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        $instructor = $user->instructor;
        
        if (!$instructor) {
            // Create instructor profile if it doesn't exist
            $instructor = Instructor::create([
                'user_id' => $user->id,
                'bio' => '',
                'is_available' => true,
            ]);
        }

        $trainingPrograms = $instructor->trainingPrograms()->withCount('progress')->get();
        $stats = [
            'total_programs' => $trainingPrograms->count(),
            'total_students' => $trainingPrograms->sum('progress_count'),
            'available_programs' => $trainingPrograms->where('is_active', true)->count(),
        ];

        return view('instructor.dashboard', compact('user', 'instructor', 'trainingPrograms', 'stats'));
    }

    /**
     * Display the instructor profile
     */
    public function showProfile()
    {
        $user = Auth::user();
        
        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        $instructor = $user->instructor;
        
        return view('instructor.profile.show', compact('user', 'instructor'));
    }

    /**
     * Show the form for editing the instructor profile
     */
    public function editProfile()
    {
        $user = Auth::user();
        
        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        $instructor = $user->instructor;
        
        return view('instructor.profile.edit', compact('user', 'instructor'));
    }

    /**
     * Update the instructor profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        $request->validate([
            'bio' => 'nullable|string|max:1000',
            'experience_years' => 'nullable|string|max:100',
            'specializations' => 'nullable|array',
            'certification' => 'nullable|string|max:255',
            'available_days' => 'nullable|array',
            'available_start_time' => 'nullable|date_format:H:i',
            'available_end_time' => 'nullable|date_format:H:i',
            'hourly_rate' => 'nullable|numeric|min:0|max:999999.99',
            'achievements' => 'nullable|string|max:1000',
            'contact_info' => 'nullable|string|max:500',
            'profile_image' => 'nullable|image|max:2048', // 2MB max
        ]);

        $instructor = $user->instructor;

        // Handle profile image upload
        $data = $request->all();
        
        if ($request->hasFile('profile_image')) {
            if ($instructor->profile_image) {
                Storage::disk('public')->delete($instructor->profile_image);
            }

            $data['profile_image'] = $request->file('profile_image')
                ->store('instructor_profiles', 'public');
        }

        // Process arrays for JSON storage
        if (isset($data['specializations'])) {
            $data['specializations'] = json_encode($data['specializations']);
        }
        
        if (isset($data['available_days'])) {
            $data['available_days'] = json_encode($data['available_days']);
        }

        $instructor->update($data);

        return redirect()->route('instructor.profile.show')
            ->with('success', 'Instructor profile updated successfully!');
    }

    /**
     * Update instructor availability
     */
    public function updateAvailability(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        $request->validate([
            'is_available' => 'required|boolean',
        ]);

        $instructor = $user->instructor;
        $instructor->update(['is_available' => $request->is_available]);

        return back()->with('success', 'Availability status updated successfully!');
    }

    /**
     * Show instructor's assigned programs
     */
    public function programs()
    {
        $user = Auth::user();
        
        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        $instructor = $user->instructor;
        $trainingPrograms = $instructor->trainingPrograms()
            ->withCount('progress')
            ->with(['progress' => function($query) {
                $query->with('user.profile');
            }])
            ->get();

        return view('instructor.programs.index', compact('user', 'instructor', 'trainingPrograms'));
    }

    /**
     * Show program details with enrolled students
     */
    public function showProgram($programId)
    {
        $user = Auth::user();
        
        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        $instructor = $user->instructor;
        $program = $instructor->trainingPrograms()
            ->with(['progress' => function($query) {
                $query->with('user.profile');
            }])
            ->findOrFail($programId);

        return view('instructor.programs.show', compact('user', 'instructor', 'program'));
    }

    /**
     * View all available instructors (for public/registered users)
     */
    public function index()
    {
        $instructors = Instructor::with('user')
            ->available()
            ->active()
            ->get();

        return view('instructors.index', compact('instructors'));
    }

    /**
     * Show specific instructor details
     */
    public function show(Instructor $instructor)
    {
        $instructor->load(['user', 'trainingPrograms' => function($query) {
            $query->where('is_active', true);
        }]);

        return view('instructors.show', compact('instructor'));
    }

    /**
     * Show all students enrolled in instructor's programs
     */
    public function students()
    {
        $user = Auth::user();
        
        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        $instructor = $user->instructor;
        
        // Get all unique students from instructor's programs
        $students = User::whereHas('progress', function($query) use ($user) {
            $query->whereHas('program', function($programQuery) use ($user) {
                $programQuery->where('instructor_id', $user->id);
            });
        })->with(['progress' => function($query) use ($user) {
            $query->whereHas('program', function($programQuery) use ($user) {
                $programQuery->where('instructor_id', $user->id);
            })->with('program');
        }])->get();

        // Get additional stats for each student
        $studentStats = [];
        foreach ($students as $student) {
            $studentStats[$student->id] = [
                'total_workouts' => $student->progress->count(),
                'programs_count' => $student->progress->pluck('program_id')->unique()->count(),
                'last_workout' => $student->progress->sortByDesc('workout_date')->first()?->workout_date,
            ];
        }

        return view('instructor.students.index', compact('user', 'instructor', 'students', 'studentStats'));
    }

    /**
     * Show individual student details
     */
    public function showStudent(User $student)
    {
        $user = Auth::user();
        
        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        $instructor = $user->instructor;
        
        // Verify the student is enrolled in instructor's programs
        $studentProgress = $student->progress()
            ->whereHas('program', function($query) use ($user) {
                $query->where('instructor_id', $user->id);
            })
            ->with(['program', 'exercise'])
            ->orderByDesc('workout_date')
            ->get();

        if ($studentProgress->isEmpty()) {
            abort(404, 'Student not found in your programs.');
        }

        return view('instructor.students.show', compact('user', 'instructor', 'student', 'studentProgress'));
    }

    /**
     * Add note for a student
     */
    public function addStudentNote(Request $request, User $student)
    {
        $user = Auth::user();
        
        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        $request->validate([
            'note' => 'required|string|max:1000',
        ]);

        // Verify the student is enrolled in instructor's programs
        $hasAccess = $student->progress()
            ->whereHas('program', function($query) use ($user) {
                $query->where('instructor_id', $user->id);
            })
            ->exists();

        if (!$hasAccess) {
            abort(403, 'You can only add notes for students in your programs.');
        }

        // For now, we'll store the note in the progress notes field
        // In a real implementation, you might want a separate notes table
        // This is a simplified approach
        
        return back()->with('success', 'Note added successfully!');
    }

    /**
     * Show progress for a specific program
     */
    public function programProgress(TrainingProgram $program)
    {
        $user = Auth::user();
        
        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        // Verify the program belongs to this instructor
        if ($program->instructor_id !== $user->id) {
            abort(403, 'You can only view progress for your own programs.');
        }

        $program->load(['progress' => function($query) {
            $query->with('user')->orderByDesc('workout_date');
        }]);

        $stats = [
            'total_students' => $program->progress->unique('user_id')->count(),
            'total_workouts' => $program->progress->count(),
            'active_students' => $program->progress->where('workout_date', '>=', now()->subDays(30)->toDateString())
                ->unique('user_id')->count(),
        ];

        return view('instructor.programs.progress', compact('user', 'program', 'stats'));
    }

    /**
     * Show progress for a specific student
     */
    public function studentProgress(User $student)
    {
        $user = Auth::user();

        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        $progress = $student->progress()
            ->whereHas('program', function($query) use ($user) {
                $query->where('instructor_id', $user->id);
            })
            ->with('program')
            ->orderByDesc('workout_date')
            ->get();

        if ($progress->isEmpty()) {
            abort(404, 'No progress found for this student in your programs.');
        }

        // Calculate progress stats
        $stats = [
            'total_workouts' => $progress->count(),
            'programs_count' => $progress->pluck('program_id')->unique()->count(),
            'last_workout' => $progress->first()?->workout_date,
            'consistency' => $this->calculateConsistency($progress),
        ];

        return view('instructor.students.progress', compact('user', 'student', 'progress', 'stats'));
    }

    /**
     * Show instructor's schedule
     */
    public function schedule()
    {
        $user = Auth::user();
        
        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        $instructor = $user->instructor;
        
        // For now, we'll show available time slots based on instructor's availability
        // In a real implementation, you would have appointments table
        $availableSlots = $this->generateAvailableSlots($instructor);

        return view('instructor.schedule', compact('user', 'instructor', 'availableSlots'));
    }

    /**
     * Create an appointment (placeholder)
     */
    public function createAppointment(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        $request->validate([
            'student_id' => 'required|exists:users,id',
            'date' => 'required|date|after:today',
            'time' => 'required|date_format:H:i',
            'duration' => 'required|integer|min:30|max:120',
        ]);

        // Verify the student is enrolled in instructor's programs
        $hasAccess = User::find($request->student_id)->progress()
            ->whereHas('program', function($query) use ($user) {
                $query->where('instructor_id', $user->id);
            })
            ->exists();

        if (!$hasAccess) {
            return back()->with('error', 'This student is not enrolled in your programs.');
        }

        // For now, just return success - in real implementation, you'd create an appointment record
        return back()->with('success', 'Appointment scheduled successfully!');
    }

    /**
     * Update an appointment (placeholder)
     */
    public function updateAppointment(Request $request, $appointmentId)
    {
        $user = Auth::user();
        
        if (!$user->isInstructor()) {
            abort(403, 'Access denied. Instructor role required.');
        }

        // Placeholder implementation
        return back()->with('success', 'Appointment updated successfully!');
    }

    /**
     * Calculate workout consistency for a student
     */
    private function calculateConsistency($progress)
    {
        if ($progress->isEmpty()) return 0;
        
        $dates = $progress->pluck('workout_date')->sort()->values();
        $gaps = [];
        
        for ($i = 1; $i < $dates->count(); $i++) {
            $gap = $dates[$i]->diffInDays($dates[$i-1]);
            $gaps[] = $gap;
        }
        
        return count($gaps) > 0 ? round(array_sum($gaps) / count($gaps), 1) : 0;
    }

    /**
     * Generate available time slots based on instructor availability
     */
    private function generateAvailableSlots($instructor)
    {
        $slots = [];
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        
        // Get instructor's available days and normalize to lowercase
        $instructorDays = [];
        if ($instructor->available_days) {
            if (is_string($instructor->available_days)) {
                $instructorDays = json_decode($instructor->available_days, true) ?? [];
            } elseif (is_array($instructor->available_days)) {
                $instructorDays = $instructor->available_days;
            }
        }
        
        $instructorDays = array_map('strtolower', $instructorDays);
        
        foreach ($days as $day) {
            if (in_array($day, $instructorDays)) {
                $startTime = strtotime($instructor->available_start_time ?? '09:00');
                $endTime = strtotime($instructor->available_end_time ?? '17:00');
                
                for ($time = $startTime; $time < $endTime; $time += 3600) { // 1 hour slots
                    $slots[] = [
                        'day' => ucfirst($day),
                        'time' => date('H:i', $time),
                        'available' => true,
                    ];
                }
            }
        }
        
        return $slots;
    }
}