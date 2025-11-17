@extends('instructor.layout')

@section('title', 'Students - FitClub Instructor')

@push('styles')
    <style>
        .students-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 2.5rem;
            border-radius: var(--radius);
            margin-bottom: 2rem;
            color: white;
            box-shadow: 0 4px 15px rgba(255, 102, 0, 0.2);
        }

        .students-header h1 {
            margin: 0 0 0.5rem 0;
            font-size: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .students-header p {
            margin: 0;
            opacity: 0.95;
            font-size: 1rem;
        }

        .students-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .student-stat-card {
            background: var(--card);
            border: 1px solid rgba(255, 102, 0, 0.3);
            border-radius: var(--radius);
            padding: 1.75rem;
            text-align: center;
            transition: all var(--transition-speed) ease;
            position: relative;
            overflow: hidden;
        }

        .student-stat-card::before {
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

        .student-stat-card:hover::before {
            transform: scaleX(1);
        }

        .student-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(255, 102, 0, 0.25);
            border-color: var(--primary);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            display: block;
            line-height: 1;
        }

        .stat-label {
            color: var(--muted-foreground);
            font-size: 0.875rem;
            margin-top: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 500;
        }

        .search-filter-section {
            background: var(--card);
            border: 1px solid var(--accent);
            border-radius: var(--radius);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .search-box {
            position: relative;
            margin-bottom: 0;
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted-foreground);
            font-size: 1.1rem;
        }

        .search-input {
            width: 100%;
            background: var(--muted);
            border: 1px solid var(--accent);
            border-radius: calc(var(--radius) / 2);
            padding: 0.875rem 1rem 0.875rem 3rem;
            color: var(--foreground);
            font-size: 1rem;
            outline: none;
            transition: all var(--transition-speed) ease;
        }

        .search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 102, 0, 0.1);
        }

        .search-input::placeholder {
            color: var(--muted-foreground);
        }

        .students-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .student-card {
            background: var(--card);
            border: 1px solid var(--accent);
            border-radius: var(--radius);
            padding: 1.75rem;
            transition: all var(--transition-speed) ease;
            position: relative;
            overflow: hidden;
        }

        .student-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform var(--transition-speed) ease;
        }

        .student-card:hover::before {
            transform: scaleX(1);
        }

        .student-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border-color: var(--primary);
        }

        .student-info {
            display: flex;
            align-items: center;
            margin-bottom: 1.25rem;
            gap: 1rem;
        }

        .student-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.25rem;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(255, 102, 0, 0.3);
        }

        .student-details {
            flex: 1;
            min-width: 0;
        }

        .student-details h4 {
            margin: 0 0 0.25rem 0;
            color: var(--foreground);
            font-size: 1.15rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .student-email {
            color: var(--muted-foreground);
            font-size: 0.875rem;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .student-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.75rem;
            margin-bottom: 1.25rem;
            padding: 1rem;
            background: var(--muted);
            border-radius: calc(var(--radius) / 2);
        }

        .student-stat {
            text-align: center;
        }

        .student-stat-value {
            font-weight: 700;
            color: var(--primary);
            display: block;
            font-size: 1.25rem;
            line-height: 1;
        }

        .student-stat-label {
            font-size: 0.75rem;
            color: var(--muted-foreground);
            margin-top: 0.25rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .student-actions {
            display: flex;
            gap: 0.75rem;
        }

        .btn {
            padding: 0.625rem 1.25rem;
            border-radius: calc(var(--radius) / 2);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all var(--transition-speed) ease;
            border: none;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            flex: 1;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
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

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--muted-foreground);
            background: var(--card);
            border: 2px dashed var(--accent);
            border-radius: var(--radius);
        }

        .empty-state i {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            opacity: 0.3;
            color: var(--primary);
        }

        .empty-state h3 {
            color: var(--foreground);
            margin-bottom: 0.5rem;
            font-size: 1.5rem;
        }

        .empty-state p {
            font-size: 1rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .students-header {
                padding: 1.5rem;
            }

            .students-header h1 {
                font-size: 1.5rem;
            }

            .students-stats {
                grid-template-columns: 1fr;
            }

            .students-grid {
                grid-template-columns: 1fr;
            }

            .student-stats {
                grid-template-columns: repeat(3, 1fr);
                gap: 0.5rem;
                padding: 0.75rem;
            }

            .student-stat-value {
                font-size: 1rem;
            }

            .student-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .search-filter-section {
                padding: 1rem;
            }

            .student-card {
                padding: 1.25rem;
            }

            .student-avatar {
                width: 50px;
                height: 50px;
                font-size: 1rem;
            }

            .stat-number {
                font-size: 2rem;
            }
        }
    </style>
@endpush

@section('instructor-content')
<div class="dashboard-container">
    <!-- Header -->
    <div class="students-header">
        <h1><i class="fas fa-users"></i> My Students</h1>
        <p>Manage and track progress of students in your training programs</p>
    </div>

    <!-- Quick Stats -->
    <div class="students-stats">
        <div class="student-stat-card">
            <span class="stat-number">{{ $students->count() }}</span>
            <div class="stat-label">Total Students</div>
        </div>
        <div class="student-stat-card">
            <span class="stat-number">{{ $students->whereIn('id', collect($studentStats)->pluck('total_workouts')->keys())->count() }}</span>
            <div class="stat-label">Active Students</div>
        </div>
        <div class="student-stat-card">
            <span class="stat-number">{{ array_sum(array_column($studentStats, 'total_workouts')) }}</span>
            <div class="stat-label">Total Workouts</div>
        </div>
    </div>

    <!-- Search -->
    <div class="search-filter-section">
        <div class="search-box">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="search-input" placeholder="Search students by name or email..." id="studentSearch">
        </div>
    </div>

    <!-- Students List -->
    @if($students->count() > 0)
        <div class="students-grid" id="studentsGrid">
            @foreach($students as $student)
                <div class="student-card" data-student-name="{{ strtolower($student->name) }}" data-student-email="{{ strtolower($student->email) }}">
                    <div class="student-info">
                        <div class="student-avatar">
                            {{ strtoupper(substr($student->name, 0, 2)) }}
                        </div>
                        <div class="student-details">
                            <h4>{{ $student->name }}</h4>
                            <p class="student-email">{{ $student->email }}</p>
                        </div>
                    </div>

                    <div class="student-stats">
                        <div class="student-stat">
                            <span class="student-stat-value">{{ $studentStats[$student->id]['total_workouts'] ?? 0 }}</span>
                            <span class="student-stat-label">Workouts</span>
                        </div>
                        <div class="student-stat">
                            <span class="student-stat-value">{{ $studentStats[$student->id]['programs_count'] ?? 0 }}</span>
                            <span class="student-stat-label">Programs</span>
                        </div>
                        <div class="student-stat">
                            <span class="student-stat-value">
                                @if($studentStats[$student->id]['last_workout'])
                                    {{ $studentStats[$student->id]['last_workout']->diffForHumans(null, true) }}
                                @else
                                    Never
                                @endif
                            </span>
                            <span class="student-stat-label">Last Active</span>
                        </div>
                    </div>

                    <div class="student-actions">
                        <a href="{{ route('instructor.students.show', $student) }}" class="btn btn-primary">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                        <a href="{{ route('instructor.students.progress', $student) }}" class="btn btn-outline">
                            <i class="fas fa-chart-line"></i> Progress
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-users"></i>
            <h3>No students enrolled yet</h3>
            <p>Students will appear here once they enroll in your training programs.</p>
        </div>
    @endif
</div>

<script>
document.getElementById('studentSearch').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const students = document.querySelectorAll('.student-card');
    
    students.forEach(student => {
        const name = student.getAttribute('data-student-name');
        const email = student.getAttribute('data-student-email');
        
        if (name.includes(searchTerm) || email.includes(searchTerm)) {
            student.style.display = 'block';
        } else {
            student.style.display = 'none';
        }
    });
});
</script>
@endsection
