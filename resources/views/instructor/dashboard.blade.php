@extends('instructor.layout')

@section('title', 'Instructor Dashboard - FitClub')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <style>
        .instructor-welcome {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 2rem;
            border-radius: var(--radius);
            margin: 2rem 0;
            color: white;
            box-shadow: 0 4px 15px rgba(255, 102, 0, 0.2);
        }

        .instructor-welcome h1 {
            margin: 0 0 0.5rem 0;
            color: white;
            font-size: var(--font-size-3xl);
        }

        .instructor-welcome p {
            margin: 0;
            opacity: 0.95;
            color: rgba(255, 255, 255, 0.9);
            font-size: var(--font-size-lg);
        }

        .instructor-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .instructor-stat-card {
            background: var(--card);
            border: 1px solid rgba(255, 102, 0, 0.3);
            border-radius: var(--radius);
            padding: 1.5rem;
            transition: all var(--transition-speed) var(--transition-ease);
            position: relative;
            overflow: hidden;
        }

        .instructor-stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--primary);
            transform: scaleX(0);
            transition: transform var(--transition-speed) var(--transition-ease);
        }

        .instructor-stat-card:hover::before {
            transform: scaleX(1);
        }

        .instructor-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(255, 102, 0, 0.25);
            border-color: var(--primary);
        }

        .stat-label {
            color: var(--text-muted);
            font-size: var(--font-size-sm);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 500;
        }

        .stat-value {
            font-size: var(--font-size-4xl);
            font-weight: 700;
            color: var(--primary);
            margin: 0 0 0.5rem 0;
            line-height: 1;
        }

        .stat-icon {
            font-size: var(--font-size-2xl);
            color: var(--primary);
            opacity: 0.8;
        }

        .program-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .program-item {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
            transition: all var(--transition-speed) var(--transition-ease);
        }

        .program-item:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary);
        }

        .program-title {
            color: var(--text-primary);
            font-size: var(--font-size-xl);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .program-description {
            color: var(--text-secondary);
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .program-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .student-count {
            background: var(--primary);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-sm);
            font-size: var(--font-size-sm);
            font-weight: 500;
        }

        .program-status {
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-sm);
            font-size: var(--font-size-sm);
            font-weight: 500;
        }

        .status-active {
            background: var(--success);
            color: white;
        }

        .status-inactive {
            background: var(--bg-tertiary);
            color: var(--text-secondary);
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1.5rem;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state h3 {
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .instructor-welcome {
                padding: 1.5rem;
            }

            .instructor-welcome h1 {
                font-size: var(--font-size-2xl);
            }

            .instructor-stats {
                grid-template-columns: 1fr;
            }

            .program-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('instructor-content')
    <!-- Welcome Section -->
    <div class="dashboard-container">
        <div class="instructor-welcome">
            <h1>Welcome back, {{ Auth::user()->name ?? $user->name }}!</h1>
            <p>You're now logged in as an instructor. Manage your fitness programs and track your students' progress.</p>
        </div>

        <!-- Stats Section -->
        <div class="instructor-stats">
            <div class="instructor-stat-card">
                <div class="stat-label">Total Programs</div>
                <div class="stat-value">{{ $stats['total_programs'] ?? 0 }}</div>
                <i class="fas fa-dumbbell stat-icon"></i>
            </div>
            <div class="instructor-stat-card">
                <div class="stat-label">Total Students</div>
                <div class="stat-value">{{ $stats['total_students'] ?? 0 }}</div>
                <i class="fas fa-users stat-icon"></i>
            </div>
            <div class="instructor-stat-card">
                <div class="stat-label">Active Programs</div>
                <div class="stat-value">{{ $stats['available_programs'] ?? 0 }}</div>
                <i class="fas fa-check-circle stat-icon"></i>
            </div>
        </div>

        <!-- Programs Section -->
        <div class="dashboard-section">
            <div class="page-header">
                <h2><i class="fas fa-dumbbell"></i> Your Training Programs</h2>
                <p>Manage and monitor your assigned training programs</p>
            </div>
            
            @if(isset($trainingPrograms) && $trainingPrograms->count() > 0)
                <div class="program-grid">
                    @foreach($trainingPrograms as $program)
                        <div class="program-item">
                            <h4 class="program-title">{{ $program->name }}</h4>
                            <p class="program-description">{{ Str::limit($program->description ?? 'No description available.', 120) }}</p>
                            <div class="program-meta">
                                <span class="student-count">
                                    <i class="fas fa-users"></i> {{ $program->progress_count ?? 0 }} Students
                                </span>
                                @if($program->is_active ?? false)
                                    <span class="program-status status-active">Active</span>
                                @else
                                    <span class="program-status status-inactive">Inactive</span>
                                @endif
                            </div>
                            <a href="{{ route('instructor.programs.show', $program) }}" class="btn btn-primary">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-dumbbell"></i>
                    <h3>No programs assigned yet</h3>
                    <p>Contact the admin to get assigned to training programs.</p>
                </div>
            @endif
        </div>
    </div>
@endsection