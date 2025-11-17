@extends('admin.layout')

@section('title', 'Admin Dashboard - FitClub')

@push('styles')
    <style>
        /* Admin Dashboard specific styles */
        .admin-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: var(--space-2xl);
            border-radius: var(--radius);
            margin-bottom: var(--space-xl);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 102, 0, 0.2);
            text-align: center;
        }

        .admin-title {
            font-size: var(--font-size-3xl);
            font-weight: 700;
            margin: 0;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-md);
        }

        .admin-subtitle {
            font-size: var(--font-size-lg);
            opacity: 0.9;
            margin: var(--space-sm) 0 0 0;
            color: rgba(255, 255, 255, 0.9);
        }

        .pending-payments-section {
            margin-bottom: var(--space-xl);
        }

        .pending-payments-header {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            margin-bottom: var(--space-lg);
            color: var(--warning);
        }

        .admin-actions-section {
            margin-bottom: var(--space-xl);
        }

        .section-title {
            font-size: var(--font-size-xl);
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: var(--space-lg);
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
            border: 1px solid rgba(255, 102, 0, 0.2);
            border-radius: var(--radius);
            text-decoration: none;
            color: var(--text-primary);
            transition: all var(--transition-speed) var(--transition-ease);
            text-align: center;
        }

        .action-card:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .action-card-icon {
            font-size: var(--font-size-2xl);
        }

        .action-card-text {
            font-weight: 500;
        }

        .recent-users-section {
            margin-bottom: var(--space-xl);
        }

        .users-table {
            background: var(--card);
            border-radius: var(--radius);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .table-header {
            background: rgba(255, 102, 0, 0.1);
            padding: var(--space-md);
            text-align: left;
            color: var(--primary);
            font-weight: 600;
            font-size: var(--font-size-sm);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .table-row {
            display: grid;
            grid-template-columns: 2fr 2fr 1fr 1fr 1fr;
            gap: var(--space-md);
            padding: var(--space-md);
            border-bottom: 1px solid var(--border);
            align-items: center;
        }

        .table-row:last-child {
            border-bottom: none;
        }

        .table-row:hover {
            background: var(--bg-secondary);
        }

        .table-cell {
            color: var(--text-primary);
            font-size: var(--font-size-sm);
        }

        .user-name {
            font-weight: 500;
        }

        .user-email {
            color: var(--text-muted);
        }

        .user-phone {
            color: var(--text-secondary);
        }

        .user-joined {
            color: var(--text-muted);
            font-size: var(--font-size-xs);
        }

        .table-actions {
            display: flex;
            gap: var(--space-sm);
            justify-content: flex-end;
        }

        .empty-state {
            text-align: center;
            padding: var(--space-xl);
            color: var(--text-muted);
            font-style: italic;
        }

        /* Modal Styles */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .modal-content {
            background: var(--card);
            padding: var(--space-2xl);
            border-radius: var(--radius);
            max-width: 500px;
            width: 90%;
            border: 1px solid var(--border);
        }

        .modal-title {
            color: var(--text-primary);
            font-size: var(--font-size-xl);
            font-weight: 600;
            margin-bottom: var(--space-lg);
        }

        .form-group {
            margin-bottom: var(--space-lg);
        }

        .form-label {
            display: block;
            color: var(--text-primary);
            font-weight: 500;
            margin-bottom: var(--space-sm);
        }

        .form-textarea {
            width: 100%;
            padding: var(--space-md);
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text-primary);
            font-size: var(--font-size-sm);
            min-height: 100px;
            resize: vertical;
        }

        .form-textarea:focus {
            outline: none;
            border-color: var(--primary);
        }

        .modal-actions {
            display: flex;
            gap: var(--space-md);
        }

        .modal-actions .btn {
            flex: 1;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .admin-header {
                padding: var(--space-xl);
                text-align: left;
            }

            .admin-title {
                font-size: var(--font-size-2xl);
                flex-direction: column;
                align-items: flex-start;
                gap: var(--space-sm);
            }

            .quick-actions-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .table-row {
                grid-template-columns: 1fr;
                gap: var(--space-sm);
                text-align: left;
            }

            .table-header {
                display: none;
            }

            .table-actions {
                justify-content: flex-start;
            }
        }

        @media (max-width: 480px) {
            .quick-actions-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('admin-content')
    <div class="dashboard-container">
        <!-- Admin Header -->
        <div class="admin-header">
            <h1 class="admin-title">
                <i class="fa-solid fa-shield-halved"></i>
                Admin Dashboard
            </h1>
            <p class="admin-subtitle">Manage your FitClub platform with ease</p>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['total_users'] }}</div>
                <div class="stat-label">Total Users</div>
            </div>

            <div class="stat-card">
                <div class="stat-number">{{ $stats['active_subscriptions'] }}</div>
                <div class="stat-label">Active Subscriptions</div>
            </div>

            <div class="stat-card">
                <div class="stat-number">₱{{ number_format($stats['total_revenue'], 2) }}</div>
                <div class="stat-label">Total Revenue</div>
            </div>

            <div class="stat-card">
                <div class="stat-number">₱{{ number_format($stats['revenue_this_month'], 2) }}</div>
                <div class="stat-label">Revenue This Month</div>
            </div>

            <div class="stat-card" style="border-color: rgba(245, 158, 11, 0.5);">
                <div class="stat-number" style="color: var(--warning);">{{ $stats['pending_payments'] }}</div>
                <div class="stat-label">⏳ Pending Payments</div>
            </div>
        </div>

        <!-- Pending Payments -->
        @if($pendingPayments->count() > 0)
        <div class="pending-payments-section">
            <div class="card">
                <h3 class="section-title">
                    <i class="fa-solid fa-clock"></i> Pending Payment Approvals
                </h3>
                
                <div class="users-table">
                    <div class="table-header">
                        <div class="table-row">
                            <div class="table-cell">User</div>
                            <div class="table-cell">Plan</div>
                            <div class="table-cell">Amount</div>
                            <div class="table-cell">Submitted</div>
                            <div class="table-cell">Actions</div>
                        </div>
                    </div>
                    <div class="table-body">
                        @foreach($pendingPayments as $subscription)
                            <div class="table-row">
                                <div class="table-cell">
                                    <div class="user-name">{{ $subscription->user->name }}</div>
                                </div>
                                <div class="table-cell">
                                    <div>{{ $subscription->plan->name }}</div>
                                </div>
                                <div class="table-cell">
                                    <div>₱{{ number_format($subscription->plan->price, 2) }}</div>
                                </div>
                                <div class="table-cell">
                                    <div class="user-joined">{{ $subscription->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="table-cell">
                                    <div class="table-actions">
                                        <a href="{{ asset('storage/' . $subscription->payment_proof) }}" 
                                           target="_blank" 
                                           class="btn btn-outline btn-sm">
                                            <i class="fa-solid fa-image"></i> View Proof
                                        </a>
                                        <form action="{{ route('admin.subscriptions.approve', $subscription->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Approve this subscription?')">
                                                <i class="fa-solid fa-check"></i> Approve
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-danger btn-sm" onclick="showRejectModal({{ $subscription->id }})">
                                            <i class="fa-solid fa-times"></i> Reject
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Quick Actions -->
        <div class="admin-actions-section">
            <div class="card">
                <h3 class="section-title">Quick Actions</h3>
                <div class="quick-actions-grid">
                    <a href="{{ route('admin.users') }}" class="action-card">
                        <span class="action-card-icon"><i class="fa-solid fa-users"></i></span>
                        <span class="action-card-text">Manage Users</span>
                    </a>
                    <a href="{{ route('admin.programs.index') }}" class="action-card">
                        <span class="action-card-icon"><i class="fa-solid fa-dumbbell"></i></span>
                        <span class="action-card-text">Manage Programs</span>
                    </a>
                    <a href="{{ route('admin.exercises.index') }}" class="action-card">
                        <span class="action-card-icon"><i class="fa-solid fa-list"></i></span>
                        <span class="action-card-text">Manage Exercises</span>
                    </a>
                    <a href="{{ route('dashboard') }}" class="action-card">
                        <span class="action-card-icon"><i class="fa-solid fa-arrow-left"></i></span>
                        <span class="action-card-text">Back to Site</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Users -->
        <div class="recent-users-section">
            <div class="card">
                <h3 class="section-title">Recent Users</h3>
                
                @if($recentUsers->count() > 0)
                    <div class="users-table">
                        <div class="table-header">
                            <div class="table-row">
                                <div class="table-cell">Name</div>
                                <div class="table-cell">Email</div>
                                <div class="table-cell">Phone</div>
                                <div class="table-cell">Joined</div>
                                <div class="table-cell">Actions</div>
                            </div>
                        </div>
                        <div class="table-body">
                            @foreach($recentUsers as $user)
                                <div class="table-row">
                                    <div class="table-cell">
                                        <div class="user-name">{{ $user->name }}</div>
                                    </div>
                                    <div class="table-cell">
                                        <div class="user-email">{{ $user->email }}</div>
                                    </div>
                                    <div class="table-cell">
                                        <div class="user-phone">{{ $user->phone_number ?? 'N/A' }}</div>
                                    </div>
                                    <div class="table-cell">
                                        <div class="user-joined">{{ $user->created_at->format('M d, Y') }}</div>
                                    </div>
                                    <div class="table-cell">
                                        <div class="table-actions">
                                            <a href="{{ route('admin.edit-user', $user) }}" class="btn btn-outline btn-sm">
                                                <i class="fa-solid fa-edit"></i> Edit
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div style="text-align: center; margin-top: var(--space-lg);">
                        <a href="{{ route('admin.users') }}" class="btn btn-primary">
                            <i class="fa-solid fa-users"></i> View All Users
                        </a>
                    </div>
                @else
                    <div class="empty-state">
                        <p>No users registered yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div id="rejectModal" class="modal">
        <div class="modal-content">
            <h3 class="modal-title">Reject Subscription</h3>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="form-group">
                    <label for="admin_notes" class="form-label">Reason for Rejection:</label>
                    <textarea 
                        id="admin_notes" 
                        name="admin_notes" 
                        class="form-textarea" 
                        required
                        placeholder="Please provide a reason for rejecting this subscription..."
                    ></textarea>
                </div>
                <div class="modal-actions">
                    <button type="submit" class="btn btn-danger">
                        <i class="fa-solid fa-times"></i> Reject
                    </button>
                    <button type="button" class="btn btn-outline" onclick="closeRejectModal()">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showRejectModal(subscriptionId) {
            const modal = document.getElementById('rejectModal');
            const form = document.getElementById('rejectForm');
            form.action = `/admin/subscriptions/${subscriptionId}/reject`;
            modal.style.display = 'flex';
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').style.display = 'none';
        }

        // Close modal on outside click
        document.getElementById('rejectModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeRejectModal();
            }
        });
    </script>
@endsection
