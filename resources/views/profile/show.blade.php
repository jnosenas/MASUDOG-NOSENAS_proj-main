@extends('user.layout')

@section('title', 'My Profile - FitClub')

@push('styles')
    <style>
        /* Profile Show Page specific styles */
        .profile-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: var(--space-2xl);
            border-radius: var(--radius);
            margin-bottom: var(--space-xl);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 102, 0, 0.2);
            text-align: center;
        }

        .profile-picture-container {
            margin-bottom: var(--space-lg);
        }

        .profile-picture {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.2);
            object-fit: cover;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .profile-picture-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: var(--font-size-4xl);
            font-weight: 700;
            margin: 0 auto;
            border: 4px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .profile-name {
            font-size: var(--font-size-3xl);
            font-weight: 700;
            margin: 0 0 var(--space-sm) 0;
            color: white;
        }

        .profile-email {
            font-size: var(--font-size-lg);
            opacity: 0.9;
            margin: 0 0 var(--space-md) 0;
            color: rgba(255, 255, 255, 0.9);
        }

        .profile-bio {
            font-size: var(--font-size-base);
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.9);
        }

        .profile-actions {
            display: flex;
            gap: var(--space-md);
            justify-content: center;
            margin-bottom: var(--space-xl);
            flex-wrap: wrap;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: var(--space-xl);
        }

        .profile-section {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: var(--space-xl);
            transition: all var(--transition-speed) var(--transition-ease);
        }

        .profile-section:hover {
            border-color: rgba(255, 102, 0, 0.4);
        }

        .profile-section h3 {
            font-size: var(--font-size-xl);
            font-weight: 600;
            color: var(--primary);
            margin: 0 0 var(--space-lg) 0;
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            padding-bottom: var(--space-md);
            border-bottom: 1px solid var(--border);
        }

        .profile-info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: var(--space-md) 0;
            border-bottom: 1px solid var(--border);
        }

        .profile-info-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .profile-info-label {
            font-size: var(--font-size-sm);
            color: var(--text-muted);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .profile-info-value {
            font-size: var(--font-size-base);
            color: var(--text-primary);
            font-weight: 500;
            text-align: right;
        }

        .fitness-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: var(--space-md);
            margin-bottom: var(--space-lg);
        }

        .stat-box {
            background: var(--bg-secondary);
            padding: var(--space-lg);
            border-radius: var(--radius);
            text-align: center;
            border: 1px solid var(--border);
            transition: all var(--transition-speed) var(--transition-ease);
        }

        .stat-box:hover {
            border-color: var(--primary);
            transform: translateY(-1px);
        }

        .stat-box-value {
            font-size: var(--font-size-2xl);
            font-weight: 700;
            color: var(--primary);
            display: block;
            line-height: 1;
            margin-bottom: var(--space-xs);
        }

        .stat-box-label {
            font-size: var(--font-size-xs);
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 500;
        }

        .bmi-category {
            text-align: center;
            margin-top: var(--space-lg);
            padding: var(--space-md);
            border-radius: var(--radius);
            border: 1px solid var(--border);
        }

        .notification-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: var(--space-md) 0;
            border-bottom: 1px solid var(--border);
        }

        .notification-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .notification-label strong {
            display: block;
            color: var(--text-primary);
            margin-bottom: var(--space-xs);
        }

        .notification-label small {
            color: var(--text-muted);
            font-size: var(--font-size-sm);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: var(--space-2xl);
            color: var(--text-muted);
        }

        .empty-state a {
            color: var(--primary);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-header {
                padding: var(--space-xl);
                text-align: center;
            }

            .profile-name {
                font-size: var(--font-size-2xl);
            }

            .profile-actions {
                flex-direction: column;
                align-items: center;
            }

            .profile-grid {
                grid-template-columns: 1fr;
                gap: var(--space-lg);
            }

            .fitness-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .profile-info-item {
                flex-direction: column;
                align-items: flex-start;
                gap: var(--space-xs);
            }

            .profile-info-value {
                text-align: left;
            }
        }

        @media (max-width: 480px) {
            .fitness-stats {
                grid-template-columns: 1fr;
            }

            .profile-picture,
            .profile-picture-placeholder {
                width: 100px;
                height: 100px;
                font-size: var(--font-size-2xl);
            }
        }
    </style>
@endpush

@section('user-content')
    <div class="dashboard-container">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-picture-container">
                @if(Auth::user()->profile_picture)
                    <img src="{{ Storage::url(Auth::user()->profile_picture) }}" 
                         alt="Profile Picture" 
                         class="profile-picture">
                @else
                    <div class="profile-picture-placeholder">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            <h1 class="profile-name">{{ Auth::user()->name }}</h1>
            <p class="profile-email">{{ Auth::user()->email }}</p>

            @if(Auth::user()->bio)
                <div class="profile-bio">
                    {{ Auth::user()->bio }}
                </div>
            @endif
        </div>

        <!-- Profile Actions -->
        <div class="profile-actions">
            <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                <i class="fa-solid fa-edit"></i> Edit Profile
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-outline">
                <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <!-- Profile Information Grid -->
        <div class="profile-grid">
            <!-- Personal Information -->
            <div class="profile-section">
                <h3><i class="fa-solid fa-user"></i> Personal Information</h3>

                <div class="profile-info-item">
                    <span class="profile-info-label">Full Name</span>
                    <span class="profile-info-value">{{ Auth::user()->name }}</span>
                </div>

                <div class="profile-info-item">
                    <span class="profile-info-label">Email</span>
                    <span class="profile-info-value">{{ Auth::user()->email }}</span>
                </div>

                <div class="profile-info-item">
                    <span class="profile-info-label">Phone</span>
                    <span class="profile-info-value">{{ Auth::user()->phone_number ?? 'Not provided' }}</span>
                </div>

                @if(Auth::user()->date_of_birth)
                    <div class="profile-info-item">
                        <span class="profile-info-label">Date of Birth</span>
                        <span class="profile-info-value">{{ Auth::user()->date_of_birth->format('F j, Y') }}</span>
                    </div>

                    <div class="profile-info-item">
                        <span class="profile-info-label">Age</span>
                        <span class="profile-info-value">{{ Auth::user()->getAge() }} years</span>
                    </div>
                @endif

                @if(Auth::user()->gender)
                    <div class="profile-info-item">
                        <span class="profile-info-label">Gender</span>
                        <span class="profile-info-value">{{ ucfirst(str_replace('_', ' ', Auth::user()->gender)) }}</span>
                    </div>
                @endif

                <div class="profile-info-item">
                    <span class="profile-info-label">Member Since</span>
                    <span class="profile-info-value">{{ Auth::user()->created_at->format('F Y') }}</span>
                </div>
            </div>

            <!-- Fitness Information -->
            <div class="profile-section">
                <h3><i class="fa-solid fa-dumbbell"></i> Fitness Profile</h3>

                @if(Auth::user()->height || Auth::user()->weight)
                    <div class="fitness-stats">
                        @if(Auth::user()->height)
                            <div class="stat-box">
                                <div class="stat-box-value">{{ Auth::user()->height }}</div>
                                <div class="stat-box-label">Height (cm)</div>
                            </div>
                        @endif

                        @if(Auth::user()->weight)
                            <div class="stat-box">
                                <div class="stat-box-value">{{ Auth::user()->weight }}</div>
                                <div class="stat-box-label">Weight (kg)</div>
                            </div>
                        @endif

                        @if(Auth::user()->getBMI())
                            <div class="stat-box">
                                <div class="stat-box-value">{{ Auth::user()->getBMI() }}</div>
                                <div class="stat-box-label">BMI</div>
                            </div>
                        @endif
                    </div>

                    @if(Auth::user()->getBMICategory())
                        <div class="bmi-category">
                            <span class="badge 
                                @if(Auth::user()->getBMICategory() === 'Normal') badge-success
                                @elseif(in_array(Auth::user()->getBMICategory(), ['Underweight', 'Overweight'])) badge-warning
                                @else badge-danger
                                @endif">
                                BMI Category: {{ Auth::user()->getBMICategory() }}
                            </span>
                        </div>
                    @endif
                @else
                    <div class="empty-state">
                        <p>No fitness data yet. <a href="{{ route('profile.edit') }}">Add your measurements</a></p>
                    </div>
                @endif

                @if(Auth::user()->fitness_goal)
                    <div class="profile-info-item" style="margin-top: var(--space-lg);">
                        <span class="profile-info-label">Fitness Goal</span>
                        <span class="profile-info-value">{{ Auth::user()->fitness_goal }}</span>
                    </div>
                @endif

                @if(Auth::user()->experience_level)
                    <div class="profile-info-item">
                        <span class="profile-info-label">Experience Level</span>
                        <span class="profile-info-value">{{ ucfirst(Auth::user()->experience_level) }}</span>
                    </div>
                @endif
            </div>

            <!-- Activity Stats -->
            <div class="profile-section">
                <h3><i class="fa-solid fa-chart-line"></i> Activity Stats</h3>

                <div class="fitness-stats">
                    <div class="stat-box">
                        <div class="stat-box-value">{{ Auth::user()->workoutLogs()->count() }}</div>
                        <div class="stat-box-label">Total Workouts</div>
                    </div>

                    <div class="stat-box">
                        <div class="stat-box-value">{{ Auth::user()->bodyMeasurements()->count() }}</div>
                        <div class="stat-box-label">Measurements</div>
                    </div>

                    <div class="stat-box">
                        <div class="stat-box-value">{{ Auth::user()->subscriptions()->count() }}</div>
                        <div class="stat-box-label">Subscriptions</div>
                    </div>

                    <div class="stat-box">
                        <div class="stat-box-value">
                            {{ (int) \Carbon\Carbon::parse(Auth::user()->created_at)->diffInDays(\Carbon\Carbon::now()) }}
                        </div>
                        <div class="stat-box-label">Days Member</div>
                    </div>
                </div>

                @if(Auth::user()->last_login_at)
                    <div class="profile-info-item" style="margin-top: var(--space-lg);">
                        <span class="profile-info-label">Last Login</span>
                        <span class="profile-info-value">{{ Auth::user()->last_login_at->diffForHumans() }}</span>
                    </div>
                @endif
            </div>

            <!-- Notification Settings -->
            <div class="profile-section">
                <h3><i class="fa-solid fa-bell"></i> Notification Preferences</h3>

                <div class="notification-item">
                    <div class="notification-label">
                        <strong>Email Notifications</strong>
                        <small>Receive updates about your workouts, subscriptions, and more</small>
                    </div>
                    <span class="badge {{ Auth::user()->email_notifications ? 'badge-success' : 'badge-danger' }}">
                        {{ Auth::user()->email_notifications ? 'Enabled' : 'Disabled' }}
                    </span>
                </div>

                <div class="notification-item">
                    <div class="notification-label">
                        <strong>SMS Notifications</strong>
                        <small>Get text messages for important updates</small>
                    </div>
                    <span class="badge {{ Auth::user()->sms_notifications ? 'badge-success' : 'badge-danger' }}">
                        {{ Auth::user()->sms_notifications ? 'Enabled' : 'Disabled' }}
                    </span>
                </div>

                <div style="margin-top: var(--space-lg); text-align: center;">
                    <a href="{{ route('profile.edit') }}#notifications" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-cog"></i> Manage Notifications
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
