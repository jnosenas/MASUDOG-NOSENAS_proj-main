@extends('instructor.layout')

@section('title', 'Student Details - FitClub Instructor')

@push('styles')
    <style>
        .student-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 2.5rem;
            border-radius: var(--radius);
            margin-bottom: 2rem;
            color: white;
            box-shadow: 0 4px 15px rgba(255, 102, 0, 0.2);
        }

        .student-profile {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .student-avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.25rem;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .student-basic-info h1 {
            margin: 0 0 0.5rem 0;
            color: white;
            font-size: 2rem;
        }

        .student-contact {
            opacity: 0.95;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .student-contact i {
            margin-right: 0.5rem;
        }

        .back-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.625rem 1.25rem;
            border-radius: calc(var(--radius) / 2);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            transition: all var(--transition-speed) ease;
            font-weight: 500;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateX(-3px);
        }

        .overview-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .overview-card {
            background: var(--card);
            border: 1px solid rgba(255, 102, 0, 0.3);
            border-radius: var(--radius);
            padding: 2rem 1.5rem;
            text-align: center;
            transition: all var(--transition-speed) ease;
            position: relative;
            overflow: hidden;
        }

        .overview-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--primary);
            transform: scaleX(0);
            transition: transform var(--transition-speed) ease;
        }

        .overview-card:hover::before {
            transform: scaleX(1);
        }

        .overview-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(255, 102, 0, 0.25);
            border-color: var(--primary);
        }

        .overview-number {
            font-size: 2.75rem;
            font-weight: 700;
            color: var(--primary);
            display: block;
            line-height: 1;
            margin-bottom: 0.75rem;
        }

        .overview-label {
            color: var(--muted-foreground);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 500;
        }

        .section {
            background: var(--card);
            border: 1px solid var(--accent);
            border-radius: var(--radius);
            padding: 2rem;
            margin-bottom: 1.5rem;
            transition: all var(--transition-speed) ease;
        }

        .section:hover {
            border-color: rgba(255, 102, 0, 0.4);
        }

        .section h3 {
            color: var(--primary);
            margin: 0 0 1.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .progress-timeline {
            position: relative;
            padding-left: 2rem;
        }

        .progress-item {
            position: relative;
            padding-bottom: 2rem;
            border-left: 2px solid var(--accent);
            padding-left: 2rem;
            margin-left: 0.5rem;
        }

        .progress-item:last-child {
            padding-bottom: 0;
            border-left: 2px solid transparent;
        }

        .progress-item::before {
            content: '';
            position: absolute;
            left: -7px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--primary);
            box-shadow: 0 0 0 3px var(--card), 0 0 0 5px var(--primary);
        }

        .progress-date {
            font-weight: 600;
            color: var(--primary);
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .progress-program {
            color: var(--foreground);
            font-weight: 600;
            margin: 0 0 0.25rem 0;
            font-size: 1.05rem;
        }

        .progress-details {
            color: var(--muted-foreground);
            font-size: 0.875rem;
            margin-bottom: 0.75rem;
        }

        .workout-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .workout-stat {
            text-align: center;
            padding: 0.75rem;
            background: var(--muted);
            border-radius: calc(var(--radius) / 2);
            border: 1px solid var(--accent);
            transition: all var(--transition-speed) ease;
        }

        .workout-stat:hover {
            border-color: var(--primary);
            background: var(--card);
        }

        .workout-stat-value {
            font-weight: 700;
            color: var(--primary);
            display: block;
            font-size: 1.1rem;
        }

        .workout-stat-label {
            font-size: 0.75rem;
            color: var(--muted-foreground);
            margin-top: 0.25rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .note-section {
            background: var(--muted);
            border-radius: calc(var(--radius) / 2);
            padding: 1rem;
            margin-top: 1rem;
            border-left: 3px solid var(--primary);
        }

        .note-section strong {
            color: var(--primary);
        }

        .note-form textarea {
            width: 100%;
            background: var(--muted);
            border: 1px solid var(--accent);
            border-radius: calc(var(--radius) / 2);
            padding: 1rem;
            color: var(--foreground);
            resize: vertical;
            min-height: 120px;
            font-family: inherit;
            font-size: 0.95rem;
            transition: all var(--transition-speed) ease;
        }

        .note-form textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 102, 0, 0.1);
        }

        .btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: calc(var(--radius) / 2);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all var(--transition-speed) ease;
            font-weight: 500;
            text-decoration: none;
        }

        .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 102, 0, 0.4);
        }

        .btn-outline {
            background: transparent;
            color: var(--muted-foreground);
            border: 1px solid var(--accent);
        }

        .btn-outline:hover {
            background: var(--accent);
            color: var(--foreground);
            border-color: var(--primary);
        }

        .programs-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1rem;
        }

        .program-card {
            background: var(--muted);
            border-radius: calc(var(--radius) / 2);
            padding: 1.25rem;
            border: 1px solid var(--accent);
            transition: all var(--transition-speed) ease;
        }

        .program-card:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .program-name {
            font-weight: 600;
            color: var(--foreground);
            margin-bottom: 0.5rem;
            font-size: 1.05rem;
        }

        .program-progress {
            color: var(--muted-foreground);
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .program-progress i {
            color: var(--primary);
        }

        .two-column-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .empty-timeline {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--muted-foreground);
        }

        .empty-timeline i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.3;
            color: var(--primary);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .two-column-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .student-header {
                padding: 1.5rem;
            }

            .student-profile {
                flex-direction: column;
                text-align: center;
            }

            .student-basic-info h1 {
                font-size: 1.5rem;
            }

            .student-contact {
                flex-direction: column;
                gap: 0.5rem;
            }

            .overview-cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .overview-number {
                font-size: 2rem;
            }

            .section {
                padding: 1.5rem;
            }

            .programs-list {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .overview-cards {
                grid-template-columns: 1fr;
            }

            .student-avatar {
                width: 70px;
                height: 70px;
                font-size: 1.75rem;
            }

            .workout-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
@endpush

@section('instructor-content')
<div class="dashboard-container">
    <!-- Back Navigation -->
    <a href="{{ route('instructor.students.index') }}" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back to Students
    </a>

    <!-- Student Header -->
    <div class="student-header">
        <div class="student-profile">
            <div class="student-avatar">
                {{ strtoupper(substr($student->name, 0, 2)) }}
            </div>
            <div class="student-basic-info">
                <h1>{{ $student->name }}</h1>
                <p class="student-contact">
                    <span><i class="fas fa-envelope"></i> {{ $student->email }}</span>
                    @if($student->phone_number)
                        <span><i class="fas fa-phone"></i> {{ $student->phone_number }}</span>
                    @endif
                </p>
            </div>
        </div>
    </div>

    <!-- Overview Stats -->
    <div class="overview-cards">
        <div class="overview-card">
            <span class="overview-number">{{ $studentProgress->count() }}</span>
            <div class="overview-label">Total Workouts</div>
        </div>
        <div class="overview-card">
            <span class="overview-number">{{ $studentProgress->unique('program_id')->count() }}</span>
            <div class="overview-label">Programs Enrolled</div>
        </div>
        <div class="overview-card">
            <span class="overview-number">
                @if($studentProgress->isNotEmpty())
                    {{ $studentProgress->sortByDesc('workout_date')->first()->workout_date->diffForHumans(null, true) }}
                @else
                    Never
                @endif
            </span>
            <div class="overview-label">Last Workout</div>
        </div>
        <div class="overview-card">
            <span class="overview-number">
                @php
                    $uniqueDates = $studentProgress->pluck('workout_date')->unique()->count();
                    echo $uniqueDates;
                @endphp
            </span>
            <div class="overview-label">Active Days</div>
        </div>
    </div>

    <div class="two-column-grid">
        <!-- Programs Overview -->
        <div class="section">
            <h3><i class="fas fa-dumbbell"></i> Enrolled Programs</h3>
            @if($studentProgress->groupBy('program_id')->count() > 0)
                <div class="programs-list">
                    @foreach($studentProgress->groupBy('program_id') as $programId => $progressGroup)
                        @php
                            $program = $progressGroup->first()->program;
                        @endphp
                        <div class="program-card">
                            <div class="program-name">{{ $program->name ?? 'Program ' . $programId }}</div>
                            <div class="program-progress">
                                <i class="fas fa-check-circle"></i>
                                {{ $progressGroup->count() }} workouts completed
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-timeline">
                    <i class="fas fa-dumbbell"></i>
                    <p>No programs enrolled yet.</p>
                </div>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="section">
            <h3><i class="fas fa-tools"></i> Quick Actions</h3>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <a href="{{ route('instructor.students.progress', $student) }}" class="btn">
                    <i class="fas fa-chart-line"></i> View Detailed Progress
                </a>
                <a href="{{ route('instructor.schedule') }}" class="btn btn-outline">
                    <i class="fas fa-calendar"></i> Schedule Session
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activity Timeline -->
    <div class="section">
        <h3><i class="fas fa-history"></i> Recent Workout History</h3>
        
        @if($studentProgress->count() > 0)
            <div class="progress-timeline">
                @foreach($studentProgress->take(10) as $progress)
                    <div class="progress-item">
                        <div class="progress-date">{{ $progress->workout_date->format('M d, Y') }}</div>
                        <div class="progress-program">
                            @if($progress->program)
                                {{ $progress->program->name ?? 'Training Program' }}
                            @else
                                Training Program
                            @endif
                        </div>
                        <div class="progress-details">
                            @if($progress->exercise)
                                Exercise: {{ $progress->exercise->name ?? 'Unknown Exercise' }}
                            @endif
                        </div>
                        
                        @if($progress->sets_completed || $progress->reps_completed || $progress->duration_minutes || $progress->weight_used)
                            <div class="workout-stats">
                                @if($progress->sets_completed)
                                    <div class="workout-stat">
                                        <span class="workout-stat-value">{{ $progress->sets_completed }}</span>
                                        <span class="workout-stat-label">Sets</span>
                                    </div>
                                @endif
                                @if($progress->reps_completed)
                                    <div class="workout-stat">
                                        <span class="workout-stat-value">{{ $progress->reps_completed }}</span>
                                        <span class="workout-stat-label">Reps</span>
                                    </div>
                                @endif
                                @if($progress->duration_minutes)
                                    <div class="workout-stat">
                                        <span class="workout-stat-value">{{ $progress->duration_minutes }}min</span>
                                        <span class="workout-stat-label">Duration</span>
                                    </div>
                                @endif
                                @if($progress->weight_used)
                                    <div class="workout-stat">
                                        <span class="workout-stat-value">{{ $progress->weight_used }}lbs</span>
                                        <span class="workout-stat-label">Weight</span>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if($progress->notes)
                            <div class="note-section">
                                <strong>Notes:</strong> {{ $progress->notes }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-timeline">
                <i class="fas fa-clock"></i>
                <p>No workout history recorded yet.</p>
            </div>
        @endif
    </div>

    <!-- Add Note Section -->
    <div class="section">
        <h3><i class="fas fa-sticky-note"></i> Add Student Note</h3>
        <div class="note-form">
            <form action="{{ route('instructor.students.notes', $student) }}" method="POST">
                @csrf
                <textarea 
                    name="note" 
                    placeholder="Add a note about this student's progress, goals, or feedback..." 
                    required
                ></textarea>
                <div style="margin-top: 1rem;">
                    <button type="submit" class="btn">
                        <i class="fas fa-plus"></i> Add Note
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
