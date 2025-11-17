@extends('skeleton.layout')

@section('title', 'Sign Up - FitClub')

@push('styles')
    <style>
        /* Register page specific styles */
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--bg-primary) 0%, var(--bg-secondary) 100%);
            padding: var(--space-lg);
        }

        .auth-card {
            background: var(--card);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            max-width: 1000px;
            width: 100%;
            min-height: 600px;
        }

        .auth-image {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .auth-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="fitness" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse"><path d="M5 10h10M5 5h10M5 15h10" stroke="rgba(255,255,255,0.1)" stroke-width="2"/></pattern></defs><rect width="100" height="100" fill="url(%23fitness)"/></svg>');
            opacity: 0.3;
        }

        .auth-image-content {
            text-align: center;
            z-index: 1;
            position: relative;
        }

        .auth-image h2 {
            font-size: var(--font-size-4xl);
            font-weight: 700;
            margin-bottom: var(--space-md);
            color: white;
        }

        .auth-image p {
            font-size: var(--font-size-lg);
            opacity: 0.9;
            color: rgba(255, 255, 255, 0.9);
        }

        .auth-form {
            padding: var(--space-2xl);
            display: flex;
            flex-direction: column;
            justify-content: center;
            max-height: 80vh;
            overflow-y: auto;
        }

        .auth-header {
            text-align: center;
            margin-bottom: var(--space-xl);
        }

        .auth-title {
            font-size: var(--font-size-2xl);
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: var(--space-sm);
        }

        .auth-subtitle {
            color: var(--text-muted);
            margin-bottom: 0;
        }

        .selected-plan-info {
            background: rgba(255, 102, 0, 0.1);
            border: 1px solid rgba(255, 102, 0, 0.3);
            border-radius: var(--radius);
            padding: var(--space-md);
            margin-bottom: var(--space-lg);
            text-align: center;
        }

        .selected-plan-info h3 {
            color: var(--primary);
            font-size: var(--font-size-lg);
            margin-bottom: var(--space-xs);
        }

        .selected-plan-info p {
            color: var(--text-secondary);
            margin: 0;
        }

        .auth-form-group {
            margin-bottom: var(--space-lg);
        }

        .auth-label {
            display: block;
            font-size: var(--font-size-sm);
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: var(--space-sm);
        }

        .auth-input {
            width: 100%;
            padding: var(--space-sm) var(--space-md);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--bg-secondary);
            color: var(--text-primary);
            font-size: var(--font-size-base);
            transition: all var(--transition-speed) var(--transition-ease);
        }

        .auth-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 102, 0, 0.1);
        }

        .auth-input::placeholder {
            color: var(--text-placeholder);
        }

        .input-group {
            display: flex;
            align-items: center;
        }

        .input-group-text {
            padding: var(--space-sm) var(--space-md);
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-right: none;
            color: var(--text-muted);
            border-radius: var(--radius-sm) 0 0 var(--radius-sm);
            font-size: var(--font-size-sm);
        }

        .input-group .auth-input {
            border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
            border-left: none;
        }

        .input-group .auth-input:focus {
            border-left: 1px solid var(--primary);
        }

        .auth-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right var(--space-sm) center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        .auth-btn {
            width: 100%;
            padding: var(--space-sm) var(--space-lg);
            margin-top: var(--space-md);
        }

        .auth-links {
            text-align: center;
            margin-top: var(--space-lg);
            padding-top: var(--space-lg);
            border-top: 1px solid var(--border);
        }

        .auth-link {
            color: var(--text-muted);
            font-size: var(--font-size-sm);
        }

        .auth-link:hover {
            color: var(--primary);
        }

        .form-help-text {
            font-size: var(--font-size-xs);
            color: var(--text-muted);
            margin-top: var(--space-xs);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .auth-container {
                padding: var(--space-md);
            }

            .auth-card {
                grid-template-columns: 1fr;
                max-width: 400px;
            }

            .auth-image {
                display: none;
            }

            .auth-form {
                padding: var(--space-xl);
                max-height: none;
            }
        }

        /* Form validation styles */
        .auth-input.is-invalid {
            border-color: var(--error);
        }

        .invalid-feedback {
            color: var(--error);
            font-size: var(--font-size-sm);
            margin-top: var(--space-xs);
            display: block;
        }
    </style>
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-image">
            <div class="auth-image-content">
                <h2>FitClub</h2>
                <p>Start your transformation journey today</p>
            </div>
        </div>
        
        <div class="auth-form">
            <div class="auth-header">
                <h1 class="auth-title">Join FitClub</h1>
                <p class="auth-subtitle">Create your account and begin your fitness transformation</p>
            </div>

            {{-- Selected Plan Info --}}
            @if(!empty($selectedPlan))
                <div class="selected-plan-info">
                    <h3>Selected Plan: {{ data_get($selectedPlan, 'name') }}</h3>
                    <p>₱{{ number_format(data_get($selectedPlan, 'price', 0), 0) }} - {{ data_get($selectedPlan, 'description') }}</p>
                </div>
            @endif

            {{-- Flash Messages --}}
            @if ($errors->has('general'))
                <div class="alert alert-error">
                    {{ $errors->first('general') }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}">
                @csrf
                <input type="hidden" name="plan_id" value="{{ old('plan_id', $selectedPlanId ?? '') }}">

                <div class="auth-form-group">
                    <label for="name" class="auth-label">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="auth-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                    >
                    @if ($errors->has('name'))
                        <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                    @endif
                </div>

                <div class="auth-form-group">
                    <label for="email" class="auth-label">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="auth-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                    >
                    @if ($errors->has('email'))
                        <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <div class="auth-form-group">
                    <label for="phone_number" class="auth-label">Phone Number (Optional)</label>
                    <div class="input-group">
                        <span class="input-group-text">+63</span>
                        <input
                            type="tel"
                            id="phone_number"
                            name="phone_number"
                            class="auth-input {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0.10);"
                            value="{{ old('phone') }}"
                            placeholder="9284594158"
                        >
                    </div>
                    @if ($errors->has('phone_number'))
                        <div class="invalid-feedback">{{ $errors->first('phone_number') }}</div>
                    @endif
                </div>

                <div class="auth-form-group">
                    <label for="password" class="auth-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="auth-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                        placeholder="Create a password"
                        required
                        minlength="6"
                    >
                    @if ($errors->has('password'))
                        <div class="invalid-feedback">{{ $errors->first('password') }}</div>
                    @endif
                    <p class="form-help-text">Minimum 6 characters</p>
                </div>

                <div class="auth-form-group">
                    <label for="confirm_password" class="auth-label">Confirm Password</label>
                    <input
                        type="password"
                        id="confirm_password"
                        name="password_confirmation"
                        class="auth-input {{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}"
                        placeholder="Confirm your password"
                        required
                    >
                    @if ($errors->has('password_confirmation'))
                        <div class="invalid-feedback">{{ $errors->first('password_confirmation') }}</div>
                    @endif
                </div>

                <div class="auth-form-group">
                    <label for="plan_id" class="auth-label">Choose a Subscription Plan</label>
                    <select
                        id="plan_id"
                        name="plan_id"
                        class="auth-input auth-select {{ $errors->has('plan_id') ? 'is-invalid' : '' }}"
                    >
                        <option value="">-- Please Select a Plan --</option>
                        @foreach(\App\Models\SubscriptionPlan::all() as $plan)
                            <option value="{{ $plan->id }}"
                            {{ old('plan_id', $selectedPlanId ?? '') == $plan->id ? 'selected' : '' }}>
                                {{ $plan->name }} — ₱{{ number_format($plan->price, 2) }}
                            </option>
                        @endforeach
                    </select>
                    @if ($errors->has('plan_id'))
                        <div class="invalid-feedback">{{ $errors->first('plan_id') }}</div>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary auth-btn">
                    <i class="fas fa-user-plus"></i>
                    Create Account
                </button>
            </form>

            <div class="auth-links">
                <a href="{{ route('login') }}" class="auth-link">
                    Already have an account? Sign in
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
