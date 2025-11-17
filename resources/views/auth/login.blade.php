@extends('skeleton.layout')

@section('title', 'Login - FitClub')

@push('styles')
    <style>
        /* Auth pages specific styles */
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
            max-width: 900px;
            width: 100%;
            min-height: 500px;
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="gym" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23gym)"/></svg>');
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
            margin: 0 var(--space-sm);
        }

        .auth-link:hover {
            color: var(--primary);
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
                <p>Transform your body and mind with expert training</p>
            </div>
        </div>
        
        <div class="auth-form">
            <div class="auth-header">
                <h1 class="auth-title">Welcome Back</h1>
                <p class="auth-subtitle">Sign in to your account to continue your fitness journey</p>
            </div>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->has('login'))
                <div class="alert alert-error">
                    {{ $errors->first('login') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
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
                        autofocus
                    >
                    @if ($errors->has('email'))
                        <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <div class="auth-form-group">
                    <label for="password" class="auth-label">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="auth-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                        placeholder="Enter your password"
                        required
                    >
                    @if ($errors->has('password'))
                        <div class="invalid-feedback">{{ $errors->first('password') }}</div>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary auth-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    Sign In
                </button>
            </form>

            <div class="auth-links">
                <a href="{{ route('register') }}" class="auth-link">
                    Don't have an account? Sign up
                </a>
                <br>
                <a href="#" class="auth-link">
                    Forgot your password?
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
