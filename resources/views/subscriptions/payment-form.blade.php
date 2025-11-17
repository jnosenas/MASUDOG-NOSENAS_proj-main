@extends('user.layout')

@section('title', 'Submit Payment - FitClub')

@push('styles')
<style>
/* Payment Form Specific Styles */
.payment-form {
    background: linear-gradient(135deg, var(--bg-primary) 0%, var(--bg-secondary) 100%);
    min-height: calc(100vh - 80px);
    padding: var(--space-xl) 0;
}

.payment-card {
    background: var(--card);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-xl);
    border: 1px solid var(--border);
    overflow: hidden;
    max-width: 900px;
    margin: 0 auto;
}

.payment-header {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    padding: var(--space-xl);
    text-align: center;
    color: white;
}

.payment-header h1 {
    margin: 0 0 var(--space-sm) 0;
    font-size: var(--size-2xl);
    font-weight: 700;
}

.payment-header p {
    margin: 0;
    opacity: 0.95;
    font-size: var(--size-lg);
}

.plan-summary-card {
    background: var(--bg-secondary);
    border-radius: var(--radius);
    padding: var(--space-lg);
    margin: var(--space-xl);
    border-left: 4px solid var(--primary);
}

.plan-title {
    color: var(--primary);
    font-size: var(--size-xl);
    font-weight: 600;
    margin-bottom: var(--space-md);
}

.plan-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--space-md);
    margin-bottom: var(--space-md);
}

.plan-detail {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: var(--space-sm);
    background: var(--bg-tertiary);
    border-radius: var(--radius-sm);
}

.plan-detail-label {
    color: var(--text-muted);
    font-size: var(--size-sm);
}

.plan-detail-value {
    color: var(--text-primary);
    font-weight: 600;
}

.plan-description {
    color: var(--text-secondary);
    font-style: italic;
    padding: var(--space-sm);
    background: rgba(255, 102, 0, 0.1);
    border-radius: var(--radius-sm);
    border-left: 3px solid var(--primary);
}

.payment-methods {
    padding: 0 var(--space-xl) var(--space-xl);
}

.payment-methods h3 {
    color: var(--text-primary);
    margin-bottom: var(--space-lg);
    font-size: var(--size-xl);
}

.methods-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: var(--space-md);
    margin-bottom: var(--space-lg);
}

.payment-method {
    background: var(--bg-secondary);
    border: 2px solid var(--border);
    border-radius: var(--radius);
    padding: var(--space-lg);
    cursor: pointer;
    transition: all var(--transition-speed) var(--transition-ease);
    text-align: center;
    position: relative;
}

.payment-method:hover {
    border-color: var(--primary);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.payment-method.active {
    border-color: var(--primary);
    background: rgba(255, 102, 0, 0.1);
}

.payment-method input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.method-icon {
    width: 60px;
    height: 60px;
    margin: 0 auto var(--space-md);
    border-radius: var(--radius);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: var(--size-2xl);
}

.gcash { background: linear-gradient(135deg, #0075f3 0%, #0051a8 100%); color: white; }
.paymaya { background: linear-gradient(135deg, #bd081c 0%, #8b0015 100%); color: white; }
.credit-card { background: linear-gradient(135deg, #374151 0%, #1f2937 100%); color: white; }
.bank-transfer { background: linear-gradient(135deg, #065f46 0%, #064e3b 100%); color: white; }

.method-name {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: var(--space-xs);
}

.method-description {
    font-size: var(--size-sm);
    color: var(--text-muted);
}

.instructions-panel {
    background: var(--bg-tertiary);
    border-radius: var(--radius);
    padding: var(--space-lg);
    margin-bottom: var(--space-lg);
    border-left: 4px solid var(--info);
    display: none;
}

.instructions-panel.show {
    display: block;
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.instructions-title {
    color: var(--info);
    font-weight: 600;
    margin-bottom: var(--space-sm);
}

.instructions-text {
    color: var(--text-secondary);
    margin: 0;
}

.form-section {
    padding: 0 var(--space-xl) var(--space-xl);
}

.form-group {
    margin-bottom: var(--space-lg);
}

.form-label {
    display: block;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: var(--space-sm);
    font-size: var(--size-sm);
}

.form-input {
    width: 100%;
    padding: var(--space-md);
    background: var(--bg-secondary);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    color: var(--text-primary);
    font-size: var(--size-base);
    transition: all var(--transition-speed) var(--transition-ease);
}

.form-input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(255, 102, 0, 0.1);
}

.form-input.error {
    border-color: var(--error);
}

.error-message {
    color: var(--error);
    font-size: var(--size-sm);
    margin-top: var(--space-xs);
}

.file-upload {
    position: relative;
    display: inline-block;
    width: 100%;
}

.file-upload input[type="file"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.file-upload-label {
    display: block;
    padding: var(--space-lg);
    background: var(--bg-secondary);
    border: 2px dashed var(--border);
    border-radius: var(--radius);
    text-align: center;
    cursor: pointer;
    transition: all var(--transition-speed) var(--transition-ease);
}

.file-upload-label:hover {
    border-color: var(--primary);
    background: rgba(255, 102, 0, 0.05);
}

.file-upload-icon {
    font-size: var(--size-2xl);
    color: var(--text-muted);
    margin-bottom: var(--space-sm);
}

.file-upload-text {
    color: var(--text-secondary);
    margin-bottom: var(--space-xs);
}

.file-upload-hint {
    font-size: var(--size-sm);
    color: var(--text-muted);
}

.amount-display {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
    padding: var(--space-lg);
    border-radius: var(--radius);
    text-align: center;
    margin-bottom: var(--space-xl);
}

.amount-label {
    font-size: var(--size-sm);
    opacity: 0.9;
    margin-bottom: var(--space-xs);
}

.amount-value {
    font-size: var(--size-3xl);
    font-weight: 700;
}

.action-buttons {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--space-md);
    padding: 0 var(--space-xl) var(--space-xl);
}

.btn-payment {
    padding: var(--space-lg) var(--space-xl);
    font-size: var(--size-lg);
    font-weight: 600;
    border-radius: var(--radius);
    border: none;
    cursor: pointer;
    transition: all var(--transition-speed) var(--transition-ease);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: var(--space-sm);
}

.btn-payment.primary {
    background: var(--primary);
    color: white;
}

.btn-payment.primary:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.btn-payment.secondary {
    background: var(--bg-secondary);
    color: var(--text-secondary);
    border: 1px solid var(--border);
}

.btn-payment.secondary:hover {
    background: var(--bg-tertiary);
    border-color: var(--text-muted);
}

.alert {
    margin: 0 var(--space-xl) var(--space-xl);
    padding: var(--space-md) var(--space-lg);
    border-radius: var(--radius);
    border-left: 4px solid;
}

.alert-success {
    background: rgba(16, 185, 129, 0.1);
    color: var(--success);
    border-color: var(--success);
}

.alert-error {
    background: rgba(239, 68, 68, 0.1);
    color: var(--error);
    border-color: var(--error);
}

/* Responsive Design */
@media (max-width: 768px) {
    .payment-form {
        padding: var(--space-md) 0;
    }
    
    .payment-card {
        margin: var(--space-md);
        border-radius: var(--radius);
    }
    
    .payment-header {
        padding: var(--space-lg);
    }
    
    .plan-summary-card,
    .payment-methods,
    .form-section,
    .action-buttons,
    .alert {
        margin-left: var(--space-md);
        margin-right: var(--space-md);
        padding-left: var(--space-md);
        padding-right: var(--space-md);
    }
    
    .plan-details {
        grid-template-columns: 1fr;
    }
    
    .methods-grid {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        grid-template-columns: 1fr;
    }
    
    .payment-header h1 {
        font-size: var(--size-xl);
    }
    
    .amount-value {
        font-size: var(--size-2xl);
    }
}

@media (max-width: 480px) {
    .payment-form {
        padding: var(--space-sm) 0;
    }
    
    .payment-header,
    .plan-summary-card,
    .payment-methods,
    .form-section,
    .action-buttons,
    .alert {
        margin-left: var(--space-sm);
        margin-right: var(--space-sm);
        padding-left: var(--space-sm);
        padding-right: var(--space-sm);
    }
}
</style>
@endpush

@section('user-content')
<div class="payment-form">
    <div class="dashboard-container">
        <div class="payment-card">
            <!-- Header -->
            <div class="payment-header">
                <h1><i class="fas fa-credit-card"></i> Submit Payment</h1>
                <p>Complete your subscription payment securely</p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin-top: var(--space-sm); margin-bottom: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Plan Summary -->
            <div class="plan-summary-card">
                <h2 class="plan-title">{{ $plan->name }}</h2>
                <div class="plan-details">
                    <div class="plan-detail">
                        <span class="plan-detail-label">Duration</span>
                        <span class="plan-detail-value">{{ $plan->duration_days }} days</span>
                    </div>
                    <div class="plan-detail">
                        <span class="plan-detail-label">Price</span>
                        <span class="plan-detail-value">₱{{ number_format($plan->price, 2) }}</span>
                    </div>
                </div>
                @if($plan->description)
                <div class="plan-description">
                    <i class="fas fa-info-circle"></i> {{ $plan->description }}
                </div>
                @endif
            </div>

            <!-- Payment Methods -->
            <div class="payment-methods">
                <h3><i class="fas fa-wallet"></i> Choose Payment Method</h3>
                <div class="methods-grid">
                    <label class="payment-method" data-method="gcash">
                        <input type="radio" name="payment_method" value="gcash">
                        <div class="method-icon gcash">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="method-name">GCash</div>
                        <div class="method-description">Quick mobile payment</div>
                    </label>
                    
                    <label class="payment-method" data-method="paymaya">
                        <input type="radio" name="payment_method" value="paymaya">
                        <div class="method-icon paymaya">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="method-name">PayMaya</div>
                        <div class="method-description">Digital wallet payment</div>
                    </label>
                    
                    <label class="payment-method" data-method="credit_card">
                        <input type="radio" name="payment_method" value="credit_card">
                        <div class="method-icon credit-card">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="method-name">Credit Card</div>
                        <div class="method-description">Secure card payment</div>
                    </label>
                    
                    <label class="payment-method" data-method="bank_transfer">
                        <input type="radio" name="payment_method" value="bank_transfer">
                        <div class="method-icon bank-transfer">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="method-name">Bank Transfer</div>
                        <div class="method-description">Direct bank transfer</div>
                    </label>
                </div>

                <!-- Dynamic Instructions -->
                <div id="payment_instructions" class="instructions-panel">
                    <h4 class="instructions-title"><i class="fas fa-info-circle"></i> <span id="instruction_title"></span></h4>
                    <p id="instruction_text" class="instructions-text"></p>
                </div>
            </div>

            <!-- Payment Form -->
            <form action="{{ route('subscription.payment.submit', $plan->id) }}" method="POST" enctype="multipart/form-data" id="paymentForm">
                @csrf

                <!-- Hidden payment method field -->
                <input type="hidden" name="payment_method" id="selectedPaymentMethod" value="">

                <div class="form-section">
                    <!-- Transaction Reference -->
                    <div class="form-group">
                        <label for="transaction_id" class="form-label">
                            <i class="fas fa-hashtag"></i> Transaction ID / Reference Number
                        </label>
                        <input
                            type="text"
                            id="transaction_id"
                            name="transaction_reference"
                            class="form-input @error('transaction_reference') error @enderror"
                            placeholder="Enter your transaction ID from the payment receipt"
                            value="{{ old('transaction_reference') }}"
                            required
                        >
                        @error('transaction_reference')
                            <span class="error-message"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Payment Notes -->
                    <div class="form-group">
                        <label for="payment_notes" class="form-label">
                            <i class="fas fa-comment"></i> Payment Notes (Optional)
                        </label>
                        <textarea
                            id="payment_notes"
                            name="payment_notes"
                            class="form-input @error('payment_notes') error @enderror"
                            placeholder="Any additional notes about your payment..."
                            rows="3"
                        >{{ old('payment_notes') }}</textarea>
                        @error('payment_notes')
                            <span class="error-message"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <!-- File Upload -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-upload"></i> Upload Payment Proof
                        </label>
                        <div class="file-upload">
                            <input type="file" name="payment_proof" id="payment_proof" accept="image/*,.pdf" required>
                            <label for="payment_proof" class="file-upload-label" id="file-upload-label">
                                <div class="file-upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div class="file-upload-text">
                                    <strong>Click to upload</strong> or drag and drop
                                </div>
                                <div class="file-upload-hint">
                                    PNG, JPG, PDF up to 5MB
                                </div>
                            </label>
                        </div>
                        @error('payment_proof')
                            <span class="error-message"><i class="fas fa-exclamation-triangle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Amount Display -->
                <div class="amount-display">
                    <div class="amount-label">Amount to Pay</div>
                    <div class="amount-value">₱{{ number_format($plan->price, 2) }}</div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button type="submit" class="btn-payment primary" id="submitBtn">
                        <i class="fas fa-paper-plane"></i>
                        <span>Confirm Payment</span>
                    </button>
                    
                    <a href="{{ route('subscription.plans') }}" class="btn-payment secondary">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back to Plans</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Payment method selection
    const paymentMethods = document.querySelectorAll('.payment-method');
    const selectedPaymentMethod = document.getElementById('selectedPaymentMethod');
    const instructionsPanel = document.getElementById('payment_instructions');
    const instructionTitle = document.getElementById('instruction_title');
    const instructionText = document.getElementById('instruction_text');

    // Payment instructions data
    const instructions = {
        gcash: {
            title: 'GCash Payment Instructions',
            text: 'Send the exact amount to our GCash number: <strong>0928-459-4158</strong>. After sending, enter your GCash reference number below.'
        },
        paymaya: {
            title: 'PayMaya Payment Instructions', 
            text: 'Pay via PayMaya using our merchant name: <strong>FitClub PH</strong>. Enter your PayMaya transaction ID after completing the payment.'
        },
        credit_card: {
            title: 'Credit Card Payment',
            text: 'You will be redirected to our secure credit card processor after confirming. Please ensure you have your card details ready.'
        },
        bank_transfer: {
            title: 'Bank Transfer Instructions',
            text: 'Transfer the amount to: <strong>BDO Account #1234-5678-90, Name: FitClub PH</strong>. Upload your deposit slip for verification.'
        }
    };

    paymentMethods.forEach(method => {
        method.addEventListener('click', function() {
            const methodValue = this.dataset.method;
            
            // Update active state
            paymentMethods.forEach(m => m.classList.remove('active'));
            this.classList.add('active');
            
            // Set hidden payment method field
            selectedPaymentMethod.value = methodValue;
            
            // Update instructions
            const instruction = instructions[methodValue];
            if (instruction) {
                instructionTitle.innerHTML = instruction.title;
                instructionText.innerHTML = instruction.text;
                instructionsPanel.classList.add('show');
            }
        });
    });

    // File upload handling
    const fileInput = document.getElementById('payment_proof');
    const fileLabel = document.querySelector('.file-upload-label');
    
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const fileName = file.name;
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            
            fileLabel.innerHTML = `
                <div class="file-upload-icon">
                    <i class="fas fa-file-check" style="color: var(--success);"></i>
                </div>
                <div class="file-upload-text">
                    <strong>Selected:</strong> ${fileName}
                </div>
                <div class="file-upload-hint">
                    Size: ${fileSize} MB
                </div>
            `;
        }
    });

    // Form submission
    const form = document.getElementById('paymentForm');
    const submitBtn = document.getElementById('submitBtn');
    
    form.addEventListener('submit', function(e) {
        // Validate payment method selection
        if (!selectedPaymentMethod.value) {
            e.preventDefault();
            alert('Please select a payment method before submitting.');
            return;
        }
        
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        submitBtn.disabled = true;
    });

    // Real-time validation
    const transactionInput = document.getElementById('transaction_id');
    transactionInput.addEventListener('input', function() {
        if (this.value.length > 0) {
            this.classList.remove('error');
        }
    });
});
</script>

@endsection
