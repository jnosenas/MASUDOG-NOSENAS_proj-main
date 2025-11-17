@extends('instructor.layout')

@section('title', 'Student Progress - FitClub Instructor')

@push('styles')
    <style>
        .progress-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 2.5rem;
            border-radius: var(--radius);
            margin-bottom: 2rem;
            color: white;
            box-shadow: 0 4px 15px rgba(255, 102, 0, 0.2);
        }

        .student-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .student-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.75rem;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .student-info h1 {
            margin: 0 0 0.25rem 0;
            color: white;
            font-size: 1.75rem;
        }

        .student-info p {
            margin: 0;
            opacity: 0.95;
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid rgba(255, 102, 0, 0.3);
            border-radius: var(--radius);
            padding: 2rem 1.5rem;
            text-align: center;
            transition: all var(--transition-speed) ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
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

        .stat-card:hover::before {
            transform: scaleX(1);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(255, 102, 0, 0.25);
            border-color: var(--primary);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            display: block;
            line-height: 1;
            margin-bottom: 0.75rem;
        }

        .stat-label {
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

        .progress-chart {
            background: var(--muted);
            border-radius: calc(var(--radius) / 2);
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .chart-placeholder {
            height: 250px;
            background: var(--card);
            border-radius: calc(var(--radius) / 2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted-foreground);
            border: 2px dashed var(--accent);
            flex-direction: column;
            gap: 1rem;
        }

        .chart-placeholder i {
            font-size: 3rem;
            opacity: 0.5;
            color: var(--primary);
        }

        .workout-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .workout-table th,
        .workout-table td {
            padding: 1rem 0.75rem;
            text-align: left;
            border-bottom: 1px solid var(--accent);
        }

        .workout-table th {
            background: var(--muted);
            color: var(--primary);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        .workout-table tbody tr {
            transition: all var(--transition-speed) ease;
        }

        .workout-table tbody tr:hover {
            background: var(--muted);
        }

        .workout-table td {
            color: var(--foreground);
        }

        .program-progress {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .progress-bar {
            flex: 1;
            height: 10px;
            background: var(--accent);
            border-radius: 5px;
            overflow: hidden;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            transition: width var(--transition-speed) ease;
            border-radius: 5px;
        }

        .progress-percentage {
            font-size: 0.875rem;
            color: var(--primary);
            font-weight: 600;
            min-width: 50px;
            text-align: right;
        }

        .date-range-filter {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .date-range-filter label {
            color: var(--foreground);
            font-weight: 500;
        }

        .filter-input {
            background: var(--muted);
            border: 1px solid var(--accent);
            border-radius: calc(var(--radius) / 2);
            padding: 0.625rem 0.875rem;
            color: var(--foreground);
            transition: all var(--transition-speed) ease;
        }

        .filter-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 102, 0, 0.1);
        }

        .btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.625rem 1.25rem;
            border-radius: calc(var(--radius) / 2);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all var(--transition-speed) ease;
            text-decoration: none;
            font-weight: 500;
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

        .insights-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1rem;
        }

        .insight-card {
            background: var(--muted);
            border-radius: calc(var(--radius) / 2);
            padding: 1.5rem;
            border: 1px solid var(--accent);
            transition: all var(--transition-speed) ease;
        }

        .insight-card:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .insight-title {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 0.75rem;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .insight-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--foreground);
        }

        .program-name {
            font-weight: 600;
            color: var(--foreground);
            margin-bottom: 0.75rem;
            font-size: 1.05rem;
        }

        .trend-positive {
            color: #22c55e;
        }

        .trend-negative {
            color: #ef4444;
        }

        .trend-neutral {
            color: var(--muted-foreground);
        }

        .two-column-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
        }

        .recommendations-box {
            background: var(--muted);
            border-radius: calc(var(--radius) / 2);
            padding: 1.25rem;
            border-left: 4px solid var(--primary);
        }

        .recommendations-box h4 {
            color: var(--primary);
            margin: 0 0 1rem 0;
            font-size: 1.05rem;
        }

        .recommendations-box p {
            color: var(--foreground);
            margin: 0;
            line-height: 1.6;
        }

        .recommendations-box i {
            margin-right: 0.5rem;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--muted-foreground);
        }

        .empty-state i {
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
            .progress-header {
                padding: 1.5rem;
            }

            .student-info {
                flex-direction: column;
                text-align: center;
            }

            .student-info h1 {
                font-size: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .stat-value {
                font-size: 2rem;
            }

            .section {
                padding: 1.5rem;
            }

            .workout-table {
                font-size: 0.875rem;
            }

            .workout-table th,
            .workout-table td {
                padding: 0.75rem 0.5rem;
            }

            .date-range-filter {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-input {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .student-avatar {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }

            .insights-grid {
                grid-template-columns: 1fr;
            }

            .workout-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
@endpush

@section('instructor-content')
<div class="dashboard-container">
    <!-- Back Navigation -->
    <a href="{{ route('instructor.students.show', $student) }}" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back to Student
    </a>

    <!-- Progress Header -->
    <div class="progress-header">
        <div class="student-info">
            <div class="student-avatar">
                {{ strtoupper(substr($student->name, 0, 2)) }}
            </div>
            <div>
                <h1>{{ $student->name }} - Progress Tracking</h1>
                <p>Detailed analytics and workout history</p>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-value">{{ $stats['total_workouts'] }}</span>
            <div class="stat-label">Total Workouts</div>
        </div>
        <div class="stat-card">
            <span class="stat-value">{{ $stats['programs_count'] }}</span>
            <div class="stat-label">Active Programs</div>
        </div>
        <div class="stat-card">
            <span class="stat-value">
                @if($stats['last_workout'])
                    {{ $stats['last_workout']->diffInDays() }}
                @else
                    -
                @endif
            </span>
            <div class="stat-label">Days Since Last Workout</div>
        </div>
        <div class="stat-card">
            <span class="stat-value">{{ $stats['consistency'] }}</span>
            <div class="stat-label">Avg Days Between Workouts</div>
        </div>
    </div>

    <!-- Program Progress Overview -->
    <div class="section">
        <h3><i class="fas fa-chart-pie"></i> Program Progress Overview</h3>
        @if($progress->groupBy('program_id')->count() > 0)
            <div class="insights-grid">
                @foreach($progress->groupBy('program_id') as $programId => $programProgress)
                    @php
                        $program = $programProgress->first()->program;
                        $workoutsCount = $programProgress->count();
                        $uniqueDays = $programProgress->pluck('workout_date')->unique()->count();
                        $completionRate = min(100, ($uniqueDays / 30) * 100);
                    @endphp
                    <div class="insight-card">
                        <div class="insight-title">{{ $program->name ?? 'Program ' . $programId }}</div>
                        <div class="program-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ round($completionRate) }}%"></div>
                            </div>
                            <span class="progress-percentage">{{ round($completionRate) }}%</span>
                        </div>
                        <div style="margin-top: 0.75rem; color: var(--muted-foreground); font-size: 0.875rem;">
                            {{ $workoutsCount }} workouts • {{ $uniqueDays }} active days
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-chart-pie"></i>
                <p>No program progress data available.</p>
            </div>
        @endif
    </div>

    <div class="two-column-grid">
        <!-- Workout History Table -->
        <div class="section">
            <h3><i class="fas fa-table"></i> Workout History</h3>
            
            <!-- Date Range Filter -->
            <div class="date-range-filter">
                <label>From:</label>
                <input type="date" class="filter-input" id="dateFrom">
                <label>To:</label>
                <input type="date" class="filter-input" id="dateTo">
                <button class="btn btn-outline" onclick="filterWorkouts()">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>

            @if($progress->count() > 0)
                <div style="overflow-x: auto;">
                    <table class="workout-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Program</th>
                                <th>Exercise</th>
                                <th>Sets</th>
                                <th>Reps</th>
                                <th>Duration</th>
                                <th>Weight</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($progress as $workout)
                                <tr>
                                    <td>{{ $workout->workout_date->format('M d, Y') }}</td>
                                    <td>{{ $workout->program->name ?? 'N/A' }}</td>
                                    <td>{{ $workout->exercise->name ?? 'N/A' }}</td>
                                    <td>{{ $workout->sets_completed ?? '-' }}</td>
                                    <td>{{ $workout->reps_completed ?? '-' }}</td>
                                    <td>{{ $workout->duration_minutes ? $workout->duration_minutes . ' min' : '-' }}</td>
                                    <td>{{ $workout->weight_used ? $workout->weight_used . ' lbs' : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-dumbbell"></i>
                    <p>No workout data available.</p>
                </div>
            @endif
        </div>

        <!-- Performance Insights -->
        <div class="section">
            <h3><i class="fas fa-lightbulb"></i> Performance Insights</h3>
            
            <div class="insights-grid">
                @php
                    $totalDuration = $progress->whereNotNull('duration_minutes')->sum('duration_minutes');
                    $avgDuration = $progress->whereNotNull('duration_minutes')->avg('duration_minutes');
                @endphp
                
                <div class="insight-card">
                    <div class="insight-title">Total Time</div>
                    <div class="insight-value">{{ $totalDuration }} min</div>
                </div>
                
                <div class="insight-card">
                    <div class="insight-title">Avg Session</div>
                    <div class="insight-value">{{ round($avgDuration ?? 0) }} min</div>
                </div>
                
                <div class="insight-card">
                    <div class="insight-title">Consistency</div>
                    <div class="insight-value {{ $stats['consistency'] <= 3 ? 'trend-positive' : ($stats['consistency'] <= 7 ? 'trend-neutral' : 'trend-negative') }}">
                        {{ $stats['consistency'] <= 3 ? 'Excellent' : ($stats['consistency'] <= 7 ? 'Good' : 'Needs Work') }}
                    </div>
                </div>
                
                <div class="insight-card">
                    <div class="insight-title">Progress Trend</div>
                    <div class="insight-value trend-positive">
                        {{ $progress->count() > 10 ? 'Improving' : 'Getting Started' }}
                    </div>
                </div>
            </div>

            <div style="margin-top: 2rem;">
                <div class="recommendations-box">
                    <h4>Recommendations</h4>
                    @if($stats['consistency'] > 7)
                        <p>
                            <i class="fas fa-exclamation-triangle" style="color: #ef4444;"></i>
                            Encourage more frequent workouts to improve consistency.
                        </p>
                    @elseif($stats['consistency'] <= 3)
                        <p>
                            <i class="fas fa-check-circle" style="color: #22c55e;"></i>
                            Great consistency! Keep up the excellent work schedule.
                        </p>
                    @else
                        <p>
                            <i class="fas fa-info-circle" style="color: var(--primary);"></i>
                            Good progress. Consider adding variety to workouts.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function filterWorkouts() {
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    
    if (!dateFrom || !dateTo) {
        alert('Please select both start and end dates');
        return;
    }
    
    // This would typically make an AJAX call to filter the data
    console.log('Filtering workouts from', dateFrom, 'to', dateTo);
}
</script>
@endsection
