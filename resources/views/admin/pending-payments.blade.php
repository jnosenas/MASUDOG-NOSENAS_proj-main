@extends('admin.layout')

@section('title', 'Pending Payments - FitClub Admin')

@push('styles')
    <style>
        .pending-payments-header {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            padding: var(--space-2xl);
            border-radius: var(--radius);
            margin-bottom: var(--space-xl);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.2);
            text-align: center;
        }

        .pending-payments-title {
            font-size: var(--font-size-3xl);
            font-weight: 700;
            margin: 0 0 var(--space-sm) 0;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-md);
        }

        .bulk-actions-bar {
            background: var(--card);
            padding: var(--space-lg);
            border-radius: var(--radius);
            margin-bottom: var(--space-lg);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: var(--space-md);
        }

        .bulk-controls {
            display: flex;
            align-items: center;
            gap: var(--space-md);
        }

        .select-all-checkbox {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }

        .payment-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            margin-bottom: var(--space-lg);
            overflow: hidden;
            transition: all var(--transition-speed) var(--transition-ease);
        }

        .payment-card:hover {
            border-color: var(--primary);
            box-shadow: var(--shadow-sm);
        }

        .payment-header {
            padding: var(--space-lg);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: var(--space-md);
        }

        .payment-user-info {
            display: flex;
            align-items: center;
            gap: var(--space-md);
        }

        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: var(--font-size-lg);
        }

        .payment-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-md);
            padding: var(--space-lg);
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: var(--space-xs);
        }

        .detail-label {
            font-size: var(--font-size-xs);
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }

        .detail-value {
            font-size: var(--font-size-sm);
            color: var(--text-primary);
            font-weight: 500;
        }

        .payment-proof-section {
            border-top: 1px solid var(--border);
            padding: var(--space-lg);
            background: var(--bg-secondary);
        }

        .payment-proof {
            max-width: 300px;
            max-height: 200px;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: transform var(--transition-speed) ease;
        }

        .payment-proof:hover {
            transform: scale(1.02);
        }

        .payment-actions {
            padding: var(--space-lg);
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: var(--space-md);
            background: var(--bg-secondary);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: var(--space-xs);
            padding: var(--space-xs) var(--space-sm);
            border-radius: var(--radius-sm);
            font-size: var(--font-size-xs);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .approve-btn {
            background: var(--success);
            color: white;
            border: none;
            padding: var(--space-sm) var(--space-lg);
            border-radius: var(--radius-sm);
            font-weight: 500;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            display: flex;
            align-items: center;
            gap: var(--space-xs);
        }

        .approve-btn:hover {
            background: #059669;
            transform: translateY(-1px);
        }

        .reject-btn {
            background: var(--error);
            color: white;
            border: none;
            padding: var(--space-sm) var(--space-lg);
            border-radius: var(--radius-sm);
            font-weight: 500;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            display: flex;
            align-items: center;
            gap: var(--space-xs);
        }

        .reject-btn:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .view-proof-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: var(--space-sm) var(--space-lg);
            border-radius: var(--radius-sm);
            font-weight: 500;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            display: flex;
            align-items: center;
            gap: var(--space-xs);
            text-decoration: none;
        }

        .view-proof-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            color: white;
        }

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
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: var(--space-lg);
        }

        .modal-title {
            font-size: var(--font-size-xl);
            font-weight: 600;
            color: var(--text-primary);
        }

        .close-btn {
            background: none;
            border: none;
            font-size: var(--font-size-xl);
            cursor: pointer;
            color: var(--text-muted);
            padding: var(--space-sm);
            border-radius: var(--radius-sm);
            transition: all var(--transition-speed) ease;
        }

        .close-btn:hover {
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        .loading-spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .bulk-actions-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .bulk-controls {
                justify-content: space-between;
            }

            .payment-details {
                grid-template-columns: 1fr;
            }

            .payment-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .payment-actions .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
@endpush

@section('admin-content')
    <div class="pending-payments-container">
        <!-- Header -->
        <div class="pending-payments-header">
            <h1 class="pending-payments-title">
                <i class="fa-solid fa-clock"></i>
                Pending Payment Approvals
            </h1>
            <p style="margin: 0; opacity: 0.9;">
                Review and approve pending subscription payments from users
            </p>
        </div>

        @if($pendingPayments->count() > 0)
            <!-- Bulk Actions Bar -->
            <div class="bulk-actions-bar">
                <div class="bulk-controls">
                    <div class="select-all-checkbox">
                        <input type="checkbox" id="select-all" class="form-checkbox">
                        <label for="select-all" class="form-label">Select All</label>
                    </div>
                </div>
                <div class="bulk-actions">
                    <button type="button" class="btn btn-success" id="bulk-approve-btn" disabled>
                        <i class="fa-solid fa-check"></i>
                        Approve Selected (<span id="selected-count">0</span>)
                    </button>
                </div>
            </div>

            <!-- Pending Payments List -->
            <div class="pending-payments-list">
                @foreach($pendingPayments as $subscription)
                    <div class="payment-card" data-subscription-id="{{ $subscription->id }}">
                        <div class="payment-header">
                            <div class="payment-user-info">
                                <div class="user-avatar">
                                    {{ strtoupper(substr($subscription->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h3 style="margin: 0; font-size: var(--font-size-lg); color: var(--text-primary);">
                                        {{ $subscription->user->name }}
                                    </h3>
                                    <p style="margin: 0; color: var(--text-muted); font-size: var(--font-size-sm);">
                                        {{ $subscription->user->email }}
                                    </p>
                                </div>
                            </div>
                            <div class="status-badge status-pending">
                                <i class="fa-solid fa-clock"></i>
                                Pending Approval
                            </div>
                        </div>

                        <div class="payment-details">
                            <div class="detail-item">
                                <div class="detail-label">Subscription Plan</div>
                                <div class="detail-value">{{ $subscription->plan->name }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Amount</div>
                                <div class="detail-value">₱{{ number_format($subscription->plan->price, 2) }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Payment Method</div>
                                <div class="detail-value">{{ ucfirst(str_replace('_', ' ', $subscription->payment_method)) }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Transaction Reference</div>
                                <div class="detail-value">{{ $subscription->transaction_reference }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Submitted</div>
                                <div class="detail-value">{{ $subscription->created_at->diffForHumans() }}</div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Duration</div>
                                <div class="detail-value">{{ $subscription->plan->duration_days }} days</div>
                            </div>
                        </div>

                        @if($subscription->payment_proof)
                            <div class="payment-proof-section">
                                <div class="detail-label">Payment Proof</div>
                                <img src="{{ asset('storage/' . $subscription->payment_proof) }}" 
                                     alt="Payment Proof" 
                                     class="payment-proof"
                                     onclick="openPaymentProofModal(this.src, '{{ $subscription->user->name }}')">
                            </div>
                        @endif

                        <div class="payment-actions">
                            <div class="payment-info">
                                <small style="color: var(--text-muted);">
                                    <i class="fa-solid fa-info-circle"></i>
                                    Subscription period: {{ $subscription->start_date->format('M j, Y') }} - {{ $subscription->end_date->format('M j, Y') }}
                                </small>
                            </div>
                            <div class="action-buttons">
                                @if($subscription->payment_proof)
                                    <a href="{{ asset('storage/' . $subscription->payment_proof) }}" 
                                       target="_blank" 
                                       class="view-proof-btn">
                                        <i class="fa-solid fa-image"></i>
                                        View Full Proof
                                    </a>
                                @endif
                                <form action="{{ route('admin.subscriptions.approve', $subscription->id) }}" 
                                      method="POST" 
                                      style="display: inline;"
                                      onsubmit="return confirm('Approve this subscription payment?')">
                                    @csrf
                                    <button type="submit" class="approve-btn">
                                        <i class="fa-solid fa-check"></i>
                                        Approve
                                    </button>
                                </form>
                                <button type="button"
                                        class="reject-btn"
                                        onclick="showRejectModal({{ $subscription->id }}, '{{ addslashes($subscription->user->name) }}')">
                                    <i class="fa-solid fa-times"></i>
                                    Reject
                                </button>
                            </div>
                        </div>

                        <!-- Individual checkbox for bulk selection -->
                        <div style="position: absolute; top: var(--space-md); right: var(--space-md);">
                            <input type="checkbox" 
                                   class="payment-checkbox" 
                                   value="{{ $subscription->id }}"
                                   onchange="updateBulkActions()">
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div style="text-align: center; padding: var(--space-2xl); background: var(--card); border-radius: var(--radius); border: 1px solid var(--border);">
                <i class="fa-solid fa-check-circle" style="font-size: 4rem; color: var(--success); margin-bottom: var(--space-lg);"></i>
                <h3 style="margin-bottom: var(--space-md); color: var(--text-primary);">All Caught Up!</h3>
                <p style="color: var(--text-muted); margin-bottom: var(--space-lg);">There are no pending payments to review.</p>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Dashboard
                </a>
            </div>
        @endif
    </div>

    <!-- Reject Payment Modal -->
    <div id="rejectModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Reject Payment</h3>
                <button type="button" class="close-btn" onclick="closeRejectModal()">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div style="margin-bottom: var(--space-lg);">
                    <p style="margin-bottom: var(--space-md); color: var(--text-secondary);">
                        Rejecting payment for: <strong id="reject-user-name"></strong>
                    </p>
                    <div class="form-group">
                        <label for="rejection_reason" class="form-label">Reason for Rejection *</label>
                        <textarea id="rejection_reason" 
                                  name="rejection_reason" 
                                  class="form-textarea" 
                                  required
                                  minlength="10"
                                  maxlength="500"
                                  placeholder="Please provide a detailed reason for rejecting this payment..."></textarea>
                        <small style="color: var(--text-muted); display: block; margin-top: var(--space-xs);">
                            This message will be visible to the user.
                        </small>
                    </div>
                </div>
                <div style="display: flex; gap: var(--space-md); justify-content: flex-end;">
                    <button type="button" class="btn btn-outline" onclick="closeRejectModal()">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fa-solid fa-times"></i>
                        Reject Payment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Payment Proof Modal -->
    <div id="paymentProofModal" class="modal">
        <div class="modal-content" style="max-width: 90vw;">
            <div class="modal-header">
                <h3 class="modal-title">Payment Proof - <span id="proof-user-name"></span></h3>
                <button type="button" class="close-btn" onclick="closePaymentProofModal()">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
            <div style="text-align: center;">
                <img id="payment-proof-image" src="" alt="Payment Proof" style="max-width: 100%; height: auto; border-radius: var(--radius);">
            </div>
        </div>
    </div>

    <script>
        // Select All functionality
        document.getElementById('select-all')?.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.payment-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActions();
        });

        // Individual checkbox change
        function updateBulkActions() {
            const checkboxes = document.querySelectorAll('.payment-checkbox:checked');
            const bulkBtn = document.getElementById('bulk-approve-btn');
            const selectedCount = document.getElementById('selected-count');
            
            selectedCount.textContent = checkboxes.length;
            bulkBtn.disabled = checkboxes.length === 0;
        }

        // Bulk approve functionality
        document.getElementById('bulk-approve-btn')?.addEventListener('click', function() {
            const checkboxes = document.querySelectorAll('.payment-checkbox:checked');
            const subscriptionIds = Array.from(checkboxes).map(cb => cb.value);
            
            if (subscriptionIds.length === 0) return;
            
            if (!confirm(`Approve ${subscriptionIds.length} selected payment(s)?`)) return;

            const btn = this;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="loading-spinner"></i> Approving...';
            btn.disabled = true;

            fetch('{{ route("admin.subscriptions.bulk-approve") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    subscription_ids: subscriptionIds
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while processing the request.');
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        });

        // Reject modal functions
        function showRejectModal(subscriptionId, userName) {
            const modal = document.getElementById('rejectModal');
            const form = document.getElementById('rejectForm');
            const userNameElement = document.getElementById('reject-user-name');
            
            form.action = `/admin/subscriptions/${subscriptionId}/reject`;
            userNameElement.textContent = userName;
            modal.style.display = 'flex';
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').style.display = 'none';
            document.getElementById('rejectForm').reset();
        }

        // Payment proof modal functions
        function openPaymentProofModal(imageSrc, userName) {
            const modal = document.getElementById('paymentProofModal');
            const image = document.getElementById('payment-proof-image');
            const userNameElement = document.getElementById('proof-user-name');
            
            image.src = imageSrc;
            userNameElement.textContent = userName;
            modal.style.display = 'flex';
        }

        function closePaymentProofModal() {
            document.getElementById('paymentProofModal').style.display = 'none';
        }

        // Close modals on outside click
        document.getElementById('rejectModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeRejectModal();
            }
        });

        document.getElementById('paymentProofModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closePaymentProofModal();
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeRejectModal();
                closePaymentProofModal();
            }
        });
    </script>
@endsection