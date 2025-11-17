@extends('user.layout')

@section('title', 'Exercise Library - FitClub')

@section('user-content')
    <!-- Exercise Library Section -->
    <div class="dashboard-container">
        <!-- Header -->
        <div class="page-header">
            <h1>
                <i class="fas fa-book me-3"></i>
                Exercise Library
            </h1>
            <p>Comprehensive collection of exercises for all fitness levels</p>
        </div>

        <!-- Search Bar -->
        <div class="card mb-lg">
            <form action="{{ route('exercises') }}" method="GET" class="search-filter">
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" 
                           class="form-input search-input" 
                           name="search"
                           placeholder="Search exercises..."
                           value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>
        </div>

        <!-- Filter Buttons -->
        @php
            $filter = request('category', 'all');
        @endphp
        <div class="card mb-xl">
            <div class="nav justify-content-center flex-wrap gap-sm">
                <a href="{{ url('exercises') }}" 
                   class="btn {{ $filter === 'all' ? 'btn-primary' : 'btn-outline' }}">
                    <i class="fas fa-th-large me-2"></i> All Exercises
                </a>
                <a href="{{ url('exercises?category=strength') }}" 
                   class="btn {{ $filter === 'strength' ? 'btn-info' : 'btn-outline' }}">
                    <i class="fas fa-dumbbell me-2"></i> Strength
                </a>
                <a href="{{ url('exercises?category=cardio') }}" 
                   class="btn {{ $filter === 'cardio' ? 'btn-danger' : 'btn-outline' }}">
                    <i class="fas fa-heart me-2"></i> Cardio
                </a>
                <a href="{{ url('exercises?category=core') }}" 
                   class="btn {{ $filter === 'core' ? 'btn-success' : 'btn-outline' }}">
                    <i class="fas fa-circle-notch me-2"></i> Core
                </a>
                <a href="{{ url('exercises?category=plyometrics') }}" 
                   class="btn {{ $filter === 'plyometrics' ? 'btn-warning' : 'btn-outline' }}">
                    <i class="fas fa-bolt me-2"></i> Plyometrics
                </a>
                <a href="{{ url('exercises?category=functional') }}" 
                   class="btn {{ $filter === 'functional' ? 'btn-secondary' : 'btn-outline' }}">
                    <i class="fas fa-running me-2"></i> Functional
                </a>
            </div>
        </div>

        <!-- Exercises Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-md" id="exercisesGrid">
            @forelse ($exercises as $exercise)
                <div class="card exercise-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <span class="fs-4 me-2">{!! $exercise->icon !!}</span>
                            <h6 class="card-title fw-bold mb-0">{{ $exercise->name }}</h6>
                        </div>

                        <p class="card-text small mb-3">{{ $exercise->description }}</p>

                        <div class="d-flex flex-wrap gap-1 mb-2">
                            <span class="badge 
                                @switch($exercise->category)
                                    @case('strength') badge-info @break
                                    @case('cardio') badge-danger @break
                                    @case('flexibility') badge-success @break
                                    @case('functional') badge-warning @break
                                    @default badge-primary
                                @endswitch text-uppercase">
                                {{ $exercise->category }}
                            </span>

                            <span class="badge 
                                @switch($exercise->difficulty)
                                    @case('beginner') badge-success @break
                                    @case('intermediate') badge-warning @break
                                    @case('expert') badge-danger @break
                                    @default badge-primary
                                @endswitch">
                                {{ ucfirst($exercise->difficulty) }}
                            </span>
                        </div>

                        <div class="small">
                            <i class="fas fa-tools me-1"></i>
                            {{ $exercise->equipment }}
                        </div>
                    </div>

                    <div class="card-footer bg-transparent border-0 pt-0">
                        <a href="{{ route('exercises.show', $exercise->id) }}" 
                           class="btn btn-outline btn-sm w-100">
                            <i class="fas fa-play me-1"></i> View Exercise
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <div class="empty-state-icon">🏋️</div>
                        <h4>No exercises found</h4>
                        <p>Try selecting a different filter or search term.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if ($exercises->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $exercises->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.exercise-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                    this.style.transition = 'all 0.3s ease';
                    this.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = '';
                });
            });
        });
    </script>
@endsection