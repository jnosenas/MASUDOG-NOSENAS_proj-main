@extends('user.layout')

@section('title', 'Dashboard - FitClub')

@push('styles')
    <style>
        /* User Dashboard specific styles */
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: var(--space-2xl);
            border-radius: var(--radius);
            margin-bottom: var(--space-xl);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 102, 0, 0.2);
            text-align: center;
        }

        .dashboard-title {
            font-size: var(--font-size-4xl);
            font-weight: 700;
            margin: 0 0 var(--space-sm) 0;
            color: white;
        }

        .dashboard-subtitle {
            font-size: var(--font-size-lg);
            opacity: 0.9;
            margin: 0 0 var(--space-sm) 0;
        }

        .welcome-message {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-sm);
            margin-bottom: var(--space-md);
            font-size: var(--font-size-xl);
        }

        .subscription-section,
        .activities-section,
        .actions-section {
            margin-bottom: var(--space-xl);
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: var(--space-lg);
            padding-bottom: var(--space-md);
            border-bottom: 1px solid var(--border);
        }

        .section-title {
            font-size: var(--font-size-xl);
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }

        .section-actions {
            display: flex;
            gap: var(--space-sm);
        }

        .subscription-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-lg);
            margin-bottom: var(--space-lg);
        }

        .detail-item {
            background: var(--bg-secondary);
            padding: var(--space-lg);
            border-radius: var(--radius);
            border: 1px solid var(--border);
        }

        .detail-label {
            font-size: var(--font-size-sm);
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: var(--space-xs);
        }

        .detail-value {
            font-size: var(--font-size-lg);
            font-weight: 600;
            color: var(--text-primary);
        }

        .progress-bar-container {
            background: var(--bg-secondary);
            border-radius: var(--radius);
            height: 8px;
            overflow: hidden;
            margin-top: var(--space-lg);
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            transition: width var(--transition-speed) ease;
        }

        .activities-list {
            display: flex;
            flex-direction: column;
            gap: var(--space-md);
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: var(--space-md);
            padding: var(--space-md);
            background: var(--card);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            transition: all var(--transition-speed) var(--transition-ease);
        }

        .activity-item:hover {
            border-color: var(--primary);
            transform: translateY(-1px);
        }

        .activity-icon {
            font-size: var(--font-size-xl);
            width: 40px;
            text-align: center;
        }

        .activity-info {
            flex: 1;
        }

        .activity-name {
            font-weight: 600;
            color: var(--text-primary);
            display: block;
            margin-bottom: var(--space-xs);
        }

        .activity-meta {
            font-size: var(--font-size-sm);
            color: var(--text-muted);
        }

        .activity-date {
            font-size: var(--font-size-sm);
            color: var(--text-muted);
            font-weight: 500;
        }

        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-lg);
        }

        .action-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: var(--space-md);
            padding: var(--space-xl);
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            text-decoration: none;
            color: var(--text-primary);
            transition: all var(--transition-speed) var(--transition-ease);
            text-align: center;
        }

        .action-card:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            color: var(--text-primary);
        }

        .action-card-icon {
            font-size: var(--font-size-2xl);
        }

        .action-card-text {
            font-weight: 500;
        }

        .empty-state {
            text-align: center;
            padding: var(--space-2xl);
            color: var(--text-muted);
        }

        .empty-state-icon {
            font-size: var(--font-size-4xl);
            margin-bottom: var(--space-md);
            opacity: 0.5;
        }

        .empty-state p {
            margin-bottom: var(--space-lg);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-header {
                padding: var(--space-xl);
                text-align: left;
            }

            .dashboard-title {
                font-size: var(--font-size-2xl);
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: var(--space-md);
            }

            .subscription-details {
                grid-template-columns: 1fr;
            }

            .quick-actions-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .activity-item {
                flex-direction: column;
                align-items: flex-start;
                text-align: left;
            }
        }

        @media (max-width: 480px) {
            .quick-actions-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-title {
                font-size: var(--font-size-xl);
            }
        }
    </style>
@endpush

@section('user-content')
    <div class="dashboard-container">
        <!-- Welcome Section -->
        <div class="dashboard-header">
            @if (session('success'))
                <div class="welcome-message">
                    <span>👋</span>
                    <span>Welcome back, {{ Auth::user()->name }}!</span>
                </div>
            @endif
            
            <h1 class="dashboard-title">FITCLUB</h1>
            <p class="dashboard-subtitle">Results start here. Push yourself because no one else will.</p>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">🏋️</div>
                <div class="stat-number">{{ $workoutStats['total_workouts'] ?? 0 }}</div>
                <div class="stat-label">Total Workouts</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div class="stat-number">{{ $workoutStats['weekly_workouts'] ?? 0 }}</div>
                <div class="stat-label">This Week</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🔥</div>
                <div class="stat-number">{{ $workoutStats['days_active'] ?? 0 }}</div>
                <div class="stat-label">Days Active</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-number">
                    @if($userSubscription)
                        {{ $daysLeft }}
                    @else
                        0
                    @endif
                </div>
                <div class="stat-label">Days Left</div>
            </div>
        </div>

        <!-- Subscription Status Section -->
        <div class="subscription-section">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fa-solid fa-credit-card"></i> Subscription Status
                    </h3>
                </div>

                @if ($userSubscription)
                    <div class="subscription-details">
                        <div class="detail-item">
                            <div class="detail-label">Plan</div>
                            <div class="detail-value">{{ $userSubscription->plan->name }}</div>
                        </div>

                        @if ($subscriptionExpiry)
                            <div class="detail-item">
                                <div class="detail-label">{{ $subscriptionStatus === 'expired' ? 'Expired On' : 'Expires On' }}</div>
                                <div class="detail-value">{{ $subscriptionExpiry->format('M j, Y') }}</div>
                            </div>

                            @if ($subscriptionStatus !== 'expired')
                                <div class="detail-item">
                                    <div class="detail-label">Days Remaining</div>
                                    <div class="detail-value">{{ $daysLeft }} days</div>
                                </div>
                            @endif
                        @endif

                        <div class="detail-item">
                            <div class="detail-label">Amount Paid</div>
                            <div class="detail-value">₱{{ number_format($userSubscription->plan->price ?? 0, 2) }}</div>
                        </div>
                    </div>

                    @if ($subscriptionStatus === 'pending')
                        <div class="alert alert-warning">
                            <i class="fa-solid fa-hourglass-half"></i> 
                            Your payment proof is being reviewed by our admin team. You'll be notified once approved.
                        </div>
                    @elseif ($subscriptionStatus === 'rejected' && $userSubscription->admin_notes)
                        <div class="alert alert-error">
                            <p style="margin: 0 0 var(--space-sm) 0; font-weight: 600;">
                                <i class="fa-solid fa-exclamation-triangle"></i> Payment Rejected
                            </p>
                            <p style="margin: 0 0 var(--space-md) 0; color: var(--text-muted);">
                                <strong>Reason:</strong> {{ $userSubscription->admin_notes }}
                            </p>
                            <a href="{{ url('#subscription-plans') }}" class="btn btn-primary">
                                <i class="fa-solid fa-redo"></i> Try Again
                            </a>
                        </div>
                    @elseif ($subscriptionStatus !== 'expired' && $daysLeft > 0)
                        <div class="progress-bar-container">
                            <div class="progress-bar" style="width: {{ ($daysLeft / 30) * 100 }}%"></div>
                        </div>
                    @endif
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">💳</div>
                        <p>You don't have an active subscription.</p>
                        <a href="{{ url('#subscription-plans') }}" class="btn btn-primary">
                            <i class="fa-solid fa-star"></i> Choose a Plan
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Activities Section -->
        <div class="activities-section">
            <div class="card">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fa-solid fa-clock-rotate-left"></i> Recent Activities
                    </h2>
                    <div class="section-actions">
                        <a href="{{ route('workout-logs.create') }}" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-plus"></i> Log Workout
                        </a>
                        <a href="{{ route('workout-logs.index') }}" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-magnifying-glass"></i> View All
                        </a>
                    </div>
                </div>

                @if (!empty($recentActivities))
                    <div class="activities-list">
                        @foreach ($recentActivities as $activity)
                            <div class="activity-item">
                                <span class="activity-icon">🏋️</span>
                                <div class="activity-info">
                                    <span class="activity-name">
                                        {{ $activity['exercise_name'] ?? $activity['program_title'] ?? 'Workout' }}
                                    </span>
                                    @if (!empty($activity['sets_completed']) || !empty($activity['reps_completed']))
                                        <span class="activity-meta">
                                            @if (!empty($activity['sets_completed']))
                                                {{ $activity['sets_completed'] }} sets
                                            @endif
                                            @if (!empty($activity['reps_completed']))
                                                × {{ $activity['reps_completed'] }} reps
                                            @endif
                                            @if (!empty($activity['weight_used']))
                                                @ {{ $activity['weight_used'] }}kg
                                            @endif
                                        </span>
                                    @endif
                                </div>
                                <span class="activity-date">
                                    {{ \Carbon\Carbon::parse($activity['workout_date'])->format('M j') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">📊</div>
                        <p>No workout activities yet.</p>
                        @if (in_array($subscriptionStatus, ['active', 'trial']))
                            <a href="{{ route('programs') }}" class="btn btn-primary">
                                <i class="fa-solid fa-play"></i> Start First Workout
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions Section -->
        <div class="actions-section">
            <div class="card">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fa-solid fa-bolt"></i> Quick Actions
                    </h2>
                </div>

                <div class="quick-actions-grid">
                    @if (in_array($subscriptionStatus, ['active', 'trial']))
                        <a href="{{ route('workout-logs.create') }}" class="action-card" style="border-color: var(--primary);">
                            <span class="action-card-icon">➕</span>
                            <span class="action-card-text">Log Workout</span>
                        </a>

                        <a href="{{ route('programs') }}" class="action-card">
                            <span class="action-card-icon">🏋️</span>
                            <span class="action-card-text">Training Programs</span>
                        </a>

                        <a href="{{ route('exercises') }}" class="action-card">
                            <span class="action-card-icon">💪</span>
                            <span class="action-card-text">Exercise Library</span>
                        </a>

                        <a href="{{ route('workout-logs.index') }}" class="action-card">
                            <span class="action-card-icon">📊</span>
                            <span class="action-card-text">My Workouts</span>
                        </a>
                    @endif

                    <a href="{{ route('profile.show') }}" class="action-card">
                        <span class="action-card-icon">👤</span>
                        <span class="action-card-text">Edit Profile</span>
                    </a>

                    @if (in_array($subscriptionStatus, ['expired', 'none']) || !$userSubscription)
                        <a href="{{ url('#subscription-plans') }}" class="action-card">
                            <span class="action-card-icon">⭐</span>
                            <span class="action-card-text">{{ $subscriptionStatus === 'expired' ? 'Renew Plan' : 'Choose a Plan' }}</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
