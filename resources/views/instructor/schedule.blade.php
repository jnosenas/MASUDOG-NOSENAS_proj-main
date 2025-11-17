@extends('instructor.layout')

@section('title', 'Schedule - FitClub Instructor')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <style>
        .schedule-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 2rem;
            border-radius: var(--radius);
            margin: 2rem 0;
            color: white;
            box-shadow: 0 4px 15px rgba(255, 102, 0, 0.2);
        }

        .schedule-header h1 {
            margin: 0 0 0.5rem 0;
            color: white;
            font-size: var(--font-size-3xl);
        }

        .schedule-header p {
            margin: 0;
            opacity: 0.95;
            color: rgba(255, 255, 255, 0.9);
            font-size: var(--font-size-lg);
        }

        .availability-status {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-sm);
            font-size: var(--font-size-sm);
            margin-top: 1rem;
            font-weight: 500;
        }

        .status-available {
            background: rgba(34, 197, 94, 0.2);
            color: var(--success);
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .status-unavailable {
            background: rgba(239, 68, 68, 0.2);
            color: var(--error);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .schedule-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .time-slot {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1rem;
            transition: all var(--transition-speed) var(--transition-ease);
        }

        .time-slot.available:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .time-slot.unavailable {
            opacity: 0.6;
            background: var(--bg-secondary);
        }

        .slot-time {
            font-size: var(--font-size-xl);
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .slot-day {
            color: var(--text-muted);
            font-size: var(--font-size-sm);
            margin-bottom: 0.75rem;
        }

        .slot-status {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: var(--font-size-sm);
        }

        .status-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .status-available {
            background: var(--success);
        }

        .status-unavailable {
            background: var(--error);
        }

        .appointment-form {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
        }

        .section {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .section h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: var(--font-size-xl);
        }

        .upcoming-appointments {
            display: grid;
            gap: 1rem;
        }

        .appointment-card {
            background: var(--bg-secondary);
            border-radius: var(--radius-sm);
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid var(--border);
        }

        .appointment-info h4 {
            margin: 0;
            color: var(--text-primary);
            font-size: var(--font-size-base);
        }

        .appointment-time {
            color: var(--text-muted);
            font-size: var(--font-size-sm);
        }

        .appointment-actions {
            display: flex;
            gap: 0.5rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 0 var(--space-md);
            }

            .schedule-header {
                padding: 1.5rem;
            }

            .schedule-header h1 {
                font-size: var(--font-size-2xl);
            }

            .schedule-grid {
                grid-template-columns: 1fr;
            }

            .appointment-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .appointment-actions {
                width: 100%;
                justify-content: flex-end;
            }
        }
    </style>
@endpush

@section('instructor-content')
    <!-- Schedule Header -->
    <div class="dashboard-container">
        <div class="schedule-header">
            <h1><i class="fas fa-calendar-alt"></i> My Schedule</h1>
            <p>Manage your availability and appointments with students</p>
            
            @if($instructor->is_available ?? false)
                <div class="availability-status status-available">
                    <i class="fas fa-circle"></i>
                    Available for Appointments
                </div>
            @else
                <div class="availability-status status-unavailable">
                    <i class="fas fa-circle"></i>
                    Currently Unavailable
                </div>
            @endif
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <!-- Available Time Slots -->
            <div>
                <div class="section">
                    <h3><i class="fas fa-clock"></i> Available Time Slots</h3>
                    
                    @if(isset($availableSlots) && count($availableSlots) > 0)
                        <div class="schedule-grid">
                            @foreach($availableSlots as $slot)
                                <div class="time-slot {{ ($slot['available'] ?? true) ? 'available' : 'unavailable' }}">
                                    <div class="slot-time">{{ $slot['time'] ?? 'N/A' }}</div>
                                    <div class="slot-day">{{ $slot['day'] ?? 'N/A' }}</div>
                                    <div class="slot-status">
                                        <div class="status-indicator {{ ($slot['available'] ?? true) ? 'status-available' : 'status-unavailable' }}"></div>
                                        <span>{{ ($slot['available'] ?? true) ? 'Available' : 'Booked' }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            <i class="fas fa-calendar-times" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                            <p>No available time slots. Please update your availability in your profile.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Appointment Scheduling -->
            <div>
                <div class="appointment-form">
                    <h3 style="color: var(--primary); margin-bottom: 1rem;">
                        <i class="fas fa-plus"></i> Schedule Appointment
                    </h3>
                    
                    <form action="{{ route('instructor.schedule.appointment') }}" method="POST">
                        @csrf
                        
                        <div class="form-group">
                            <label class="form-label">Select Student</label>
                            <select name="student_id" class="form-select" required>
                                <option value="">Choose a student...</option>
                                @if(isset($students) && $students->count() > 0)
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}">{{ $student->name }}</option>
                                    @endforeach
                                @else
                                    <!-- Fallback placeholder -->
                                    <option value="1">John Doe - Beginner Program</option>
                                    <option value="2">Jane Smith - Advanced Training</option>
                                @endif
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Time</label>
                            <select name="time" class="form-select" required>
                                <option value="">Select time...</option>
                                <option value="09:00">9:00 AM</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="14:00">2:00 PM</option>
                                <option value="15:00">3:00 PM</option>
                                <option value="16:00">4:00 PM</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Duration (minutes)</label>
                            <select name="duration" class="form-select" required>
                                <option value="30">30 minutes</option>
                                <option value="60">1 hour</option>
                                <option value="90">1.5 hours</option>
                                <option value="120">2 hours</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Notes (optional)</label>
                            <textarea name="notes" class="form-textarea" rows="3" placeholder="Any special instructions or goals for this session..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-calendar-plus"></i>
                            Schedule Appointment
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Upcoming Appointments -->
        <div class="section">
            <h3><i class="fas fa-list"></i> Upcoming Appointments</h3>
            
            <div class="upcoming-appointments">
                <!-- Placeholder appointments - would be populated from database -->
                <div class="appointment-card">
                    <div class="appointment-info">
                        <h4>John Doe</h4>
                        <div class="appointment-time">Today at 2:00 PM - Beginner Program</div>
                    </div>
                    <div class="appointment-actions">
                        <button class="btn btn-outline">
                            <i class="fas fa-edit"></i>
                            Reschedule
                        </button>
                        <button class="btn btn-outline">
                            <i class="fas fa-times"></i>
                            Cancel
                        </button>
                    </div>
                </div>

                <div class="appointment-card">
                    <div class="appointment-info">
                        <h4>Jane Smith</h4>
                        <div class="appointment-time">Tomorrow at 10:00 AM - Advanced Training</div>
                    </div>
                    <div class="appointment-actions">
                        <button class="btn btn-outline">
                            <i class="fas fa-edit"></i>
                            Reschedule
                        </button>
                        <button class="btn btn-outline">
                            <i class="fas fa-times"></i>
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection