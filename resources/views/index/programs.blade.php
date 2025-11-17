@extends('user.layout')

@section('title', 'Training Programs - FitClub')

@section('user-content')
    <!-- Programs Section -->
    <div class="dashboard-container">
        <!-- Header -->
        <div class="page-header">
            <h1>
                <i class="fas fa-dumbbell me-3"></i>
                Training Programs
            </h1>
            <p>Professional programs designed for every fitness level</p>
        </div>

        <!-- Filter Buttons -->
        <div class="card mb-xl">
            <div class="nav justify-content-center flex-wrap gap-sm">
                <a href="{{ url('programs?level=all') }}"
                   class="btn {{ ($filter ?? 'all') === 'all' ? 'btn-primary' : 'btn-outline' }}">
                    <i class="fas fa-bullseye me-1"></i> All Levels
                </a>
                <a href="{{ url('programs?level=beginner') }}"
                   class="btn {{ ($filter ?? '') === 'beginner' ? 'btn-success' : 'btn-outline' }}">
                    <i class="fas fa-seedling me-1"></i> Beginner
                </a>
                <a href="{{ url('programs?level=intermediate') }}"
                   class="btn {{ ($filter ?? '') === 'intermediate' ? 'btn-warning' : 'btn-outline' }}">
                    <i class="fas fa-chart-line me-1"></i> Intermediate
                </a>
                <a href="{{ url('programs?level=expert') }}"
                   class="btn {{ ($filter ?? '') === 'expert' ? 'btn-danger' : 'btn-outline' }}">
                    <i class="fas fa-star me-1"></i> Expert
                </a>
                <a href="{{ url('programs?level=hardcore') }}"
                   class="btn {{ ($filter ?? '') === 'hardcore' ? 'btn-secondary' : 'btn-outline' }}">
                    <i class="fas fa-fire me-1"></i> Hardcore
                </a>
            </div>
        </div>

        <!-- Programs Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
            @forelse ($filteredPrograms as $program)
                <div class="card program-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <span class="fs-2 me-3">{{ $program['icon'] }}</span>
                            <h5 class="card-title fw-bold mb-0">
                                {{ $program['title'] }}
                            </h5>
                        </div>

                        <p class="card-text mb-4">
                            {{ $program['description'] }}
                        </p>

                        <div class="mb-4">
                            <div class="row g-2 text-sm">
                                <div class="col-6">
                                    <small>Duration:</small>
                                    <div class="fw-medium">{{ $program['duration'] }}</div>
                                </div>
                                <div class="col-6">
                                    <small>Workouts:</small>
                                    <div class="fw-medium">{{ $program['workouts'] }}</div>
                                </div>
                                <div class="col-12 mt-2">
                                    <small>Equipment:</small>
                                    <div class="fw-medium">{{ $program['equipment'] }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge 
                                @switch($program['level'])
                                    @case('beginner') badge-success @break
                                    @case('intermediate') badge-warning @break
                                    @case('expert') badge-danger @break
                                    @case('hardcore') badge-secondary @break
                                    @default badge-primary
                                @endswitch
                                px-3 py-2">
                                {{ ucfirst($program['level']) }}
                            </span>

                            <button class="btn btn-primary btn-sm" onclick="viewProgram({{ $program['id'] }})">
                                <i class="fas fa-eye me-1"></i> View Program
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <div class="empty-state-icon">🔍</div>
                        <h4>No programs found</h4>
                        <p>Try selecting a different level filter.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    @push('scripts')
        <script>
            function viewProgram(programId) {
                window.location.href = '{{ url('programs') }}/' + programId;
            }

            document.addEventListener('DOMContentLoaded', function () {
                const cards = document.querySelectorAll('.program-card');
                cards.forEach(card => {
                    card.addEventListener('mouseenter', function () {
                        this.style.transform = 'translateY(-5px)';
                        this.style.transition = 'all 0.3s ease';
                    });
                    card.addEventListener('mouseleave', function () {
                        this.style.transform = 'translateY(0)';
                    });
                });
            });
        </script>
    @endpush
@endsection
