@extends('skeleton.layout')

@section('title', 'Choose Your Plan - FitClub')

@section('content')

@include('index.header')

<main class="content-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="display-4 mb-3">Choose Your Perfect Plan</h1>
            <p class="lead">Unlock your fitness journey with our flexible subscription plans designed for every lifestyle.</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger text-center mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="row">
            @foreach($plans as $plan)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="subscription-card h-100 {{ $plan->name === 'Premium' ? 'popular' : '' }} {{ $plan->name === 'Trial' ? 'trial-plan' : '' }}">
                        
                        @if($plan->name === 'Premium')
                            <div class="plan-badge">Most Popular</div>
                        @endif

                        <div class="plan-header">
                            <h3>{{ $plan->name }}</h3>
                            <div class="plan-price">
                                <span class="currency">₱</span>
                                <span class="amount">{{ number_format($plan->price, 0) }}</span>
                                <span class="period">
                                    @if($plan->duration_days == 7)
                                        /week
                                    @elseif($plan->duration_days == 30)
                                        /month
                                    @elseif($plan->duration_days == 90)
                                        /3 months
                                    @elseif($plan->duration_days == 365)
                                        /year
                                    @else
                                        /{{ $plan->duration_days }} days
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="plan-content">
                            <p class="plan-description">{{ $plan->description }}</p>

                            @if($plan->features)
                                <ul class="plan-features">
                                    @foreach($plan->features as $feature)
                                        <li>
                                            <i class="fas fa-check"></i>
                                            {{ $feature }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="plan-footer">
                            @auth
                                @if(Auth::user()->subscriptions()
                                    ->where('plan_id', $plan->id)
                                    ->where('payment_status', 'approved')
                                    ->exists())
                                    <button class="btn btn-success w-100" disabled>
                                        <i class="fas fa-check-circle"></i> Current Plan
                                    </button>
                                @elseif(Auth::user()->subscriptions()
                                    ->where('plan_id', $plan->id)
                                    ->where('payment_status', 'pending')
                                    ->exists())
                                    <button class="btn btn-warning w-100" disabled>
                                        <i class="fas fa-clock"></i> Payment Pending
                                    </button>
                                @else
                                    <a href="{{ route('subscription.payment.form', $plan->id) }}" 
                                       class="btn {{ $plan->name === 'Trial' ? 'btn-outline-primary' : 'btn-primary' }} w-100">
                                        <i class="fas fa-credit-card"></i> 
                                        {{ $plan->name === 'Trial' ? 'Start Free Trial' : 'Choose Plan' }}
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('register', ['plan' => $plan->id]) }}" 
                                   class="btn {{ $plan->name === 'Trial' ? 'btn-outline-primary' : 'btn-primary' }} w-100">
                                    <i class="fas fa-user-plus"></i> 
                                    {{ $plan->name === 'Trial' ? 'Login to Start Trial' : 'Register to Subscribe' }}
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Additional Information -->
        <div class="row mt-5">
            <div class="col-lg-8 mx-auto">
                <div class="card">
                    <div class="card-body text-center">
                        <h4>Why Choose FitClub?</h4>
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="feature-icon">
                                    <i class="fas fa-shield-alt fa-3x text-primary"></i>
                                </div>
                                <h6>Secure Payments</h6>
                                <p class="text-muted">Your payment information is protected with industry-standard encryption.</p>
                            </div>
                            <div class="col-md-4">
                                <div class="feature-icon">
                                    <i class="fas fa-clock fa-3x text-primary"></i>
                                </div>
                                <h6>24/7 Access</h6>
                                <p class="text-muted">Train anytime, anywhere with our flexible workout schedules.</p>
                            </div>
                            <div class="col-md-4">
                                <div class="feature-icon">
                                    <i class="fas fa-users fa-3x text-primary"></i>
                                </div>
                                <h6>Expert Support</h6>
                                <p class="text-muted">Get guidance from certified fitness instructors and nutritionists.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
.subscription-card {
    background: linear-gradient(145deg, #1e1e2e, #2a2a3e);
    border: 1px solid #333;
    border-radius: 16px;
    padding: 2rem;
    position: relative;
    transition: all 0.3s ease;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.subscription-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 48px rgba(0, 0, 0, 0.4);
}

.subscription-card.popular {
    border: 2px solid #ff6b35;
    background: linear-gradient(145deg, #1e1e2e, #2a2a3e), linear-gradient(45deg, rgba(255, 107, 53, 0.1), transparent);
}

.subscription-card.trial-plan {
    border: 2px solid #28a745;
    background: linear-gradient(145deg, #1e1e2e, #2a2a3e), linear-gradient(45deg, rgba(40, 167, 69, 0.1), transparent);
}

.plan-badge {
    position: absolute;
    top: -12px;
    left: 50%;
    transform: translateX(-50%);
    background: linear-gradient(45deg, #ff6b35, #ff8c42);
    color: white;
    padding: 8px 20px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
    box-shadow: 0 4px 16px rgba(255, 107, 53, 0.4);
}

.plan-header {
    text-align: center;
    margin-bottom: 1.5rem;
}

.plan-header h3 {
    color: #ff6b35;
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.plan-price {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 2px;
}

.plan-price .currency {
    font-size: 1.5rem;
    color: #ff6b35;
    font-weight: 600;
}

.plan-price .amount {
    font-size: 3rem;
    font-weight: 700;
    color: #ff6b35;
}

.plan-price .period {
    font-size: 1rem;
    color: #888;
    margin-left: 4px;
}

.plan-description {
    color: #ccc;
    text-align: center;
    margin-bottom: 1.5rem;
    font-size: 1.1rem;
}

.plan-features {
    list-style: none;
    padding: 0;
    margin: 0 0 2rem 0;
}

.plan-features li {
    padding: 0.5rem 0;
    color: #ddd;
    display: flex;
    align-items: center;
}

.plan-features li i {
    color: #28a745;
    margin-right: 0.75rem;
    width: 16px;
    flex-shrink: 0;
}

.plan-footer {
    margin-top: auto;
}

.btn-primary {
    background: linear-gradient(45deg, #ff6b35, #ff8c42);
    border: none;
    border-radius: 8px;
    padding: 12px 24px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: linear-gradient(45deg, #e55a2b, #e6792e);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(255, 107, 53, 0.4);
}

.btn-outline-primary {
    border: 2px solid #28a745;
    color: #28a745;
    background: transparent;
    border-radius: 8px;
    padding: 12px 24px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-outline-primary:hover {
    background: #28a745;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(40, 167, 69, 0.4);
}

.btn-success {
    background: #28a745;
    border: none;
    border-radius: 8px;
    padding: 12px 24px;
    font-weight: 600;
}

.btn-warning {
    background: #ffc107;
    border: none;
    border-radius: 8px;
    padding: 12px 24px;
    font-weight: 600;
    color: #212529;
}

.feature-icon {
    margin-bottom: 1rem;
}

@media (max-width: 768px) {
    .subscription-card {
        padding: 1.5rem;
    }
    
    .plan-price .amount {
        font-size: 2.5rem;
    }
    
    .plan-header h3 {
        font-size: 1.5rem;
    }
}
</style>

@endsection