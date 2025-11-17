@extends('skeleton.layout')

@section('title', $title ?? 'FitClub Instructor')

@push('styles')
    <!-- Page-specific instructor styles -->
    <style>
        /* Instructor-specific customizations */
        .instructor-header {
            background: var(--card);
            border-bottom: 1px solid var(--border);
            padding: var(--space-md) 0;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: var(--container-max-width);
            margin: 0 auto;
            padding: 0 var(--space-lg);
            gap: var(--space-lg);
        }

        .logo {
            font-size: var(--font-size-xl);
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            flex-shrink: 0;
        }

        .logo:hover {
            color: var(--primary-light);
        }

        /* Desktop Navigation */
        .instructor-nav-desktop {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }

        /* Mobile Navigation */
        .instructor-nav-mobile {
            display: none;
            flex-direction: column;
            gap: var(--space-xs);
            padding: var(--space-md);
            background: var(--bg-secondary);
            border-top: 1px solid var(--border);
        }

        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--text-primary);
            font-size: var(--font-size-lg);
            cursor: pointer;
            padding: var(--space-sm);
            border-radius: var(--radius-sm);
            transition: all var(--transition-speed) var(--transition-ease);
        }

        .mobile-menu-toggle:hover {
            background: var(--accent);
            color: var(--primary);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: var(--space-md);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: var(--space-md);
        }

        .user-avatar {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            color: var(--text-secondary);
            font-weight: 500;
        }

        .user-avatar i {
            font-size: var(--font-size-lg);
            color: var(--primary);
        }

        .user-name {
            font-size: var(--font-size-sm);
            max-width: 120px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .logout-form {
            margin: 0;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: var(--space-xs);
            padding: var(--space-xs) var(--space-sm);
            background: transparent;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text-secondary);
            font-size: var(--font-size-sm);
            cursor: pointer;
            transition: all var(--transition-speed) var(--transition-ease);
            text-decoration: none;
        }

        .logout-btn:hover {
            background: var(--error);
            border-color: var(--error);
            color: white;
            transform: translateY(-1px);
        }

        .logout-btn-mobile {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            width: 100%;
            padding: var(--space-sm) var(--space-md);
            background: transparent;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--error);
            font-size: var(--font-size-sm);
            cursor: pointer;
            transition: all var(--transition-speed) var(--transition-ease);
            text-decoration: none;
            font-weight: 500;
        }

        .logout-btn-mobile:hover {
            background: var(--error);
            color: white;
        }

        .mobile-logout {
            margin-top: var(--space-sm);
            padding-top: var(--space-sm);
            border-top: 1px solid var(--border);
        }

        /* Flash Messages */
        .flash-message {
            margin: var(--space-md) 0;
            padding: var(--space-md);
            border-radius: var(--radius);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }

        .flash-message.success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .flash-message.error {
            background: rgba(239, 68, 68, 0.1);
            color: var(--error);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .flash-message.warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .header-content {
                flex-wrap: wrap;
                gap: var(--space-md);
            }

            .instructor-nav-desktop {
                order: 3;
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                padding: 0 var(--space-md);
            }

            .instructor-nav-desktop {
                display: none;
            }

            .mobile-menu-toggle {
                display: block;
            }

            .user-avatar .user-name {
                display: none;
            }

            .user-avatar {
                font-size: var(--font-size-lg);
            }

            .logout-btn span {
                display: none;
            }

            .mobile-nav-open .instructor-nav-mobile {
                display: flex;
            }

            .dashboard-container {
                padding: var(--space-md);
            }
        }

        @media (max-width: 480px) {
            .header-content {
                padding: 0 var(--space-sm);
            }

            .logo {
                font-size: var(--font-size-lg);
            }

            .header-actions {
                gap: var(--space-sm);
            }

            .mobile-menu-toggle {
                padding: var(--space-xs);
            }
        }
    </style>
@endpush

@section('content')
    <!-- Instructor Header -->
    <header class="instructor-header">
        <div class="header-content">
            <div class="logo">
                <a href="{{ route('instructor.dashboard') }}">FitClub Instructor</a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="instructor-nav-desktop">
                @auth
                    <a href="{{ route('instructor.dashboard') }}" 
                       class="nav-link {{ request()->routeIs('instructor.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('instructor.students.index') }}" 
                       class="nav-link {{ request()->routeIs('instructor.students.*') ? 'active' : '' }}">
                        <i class="fas fa-user-graduate"></i>
                        <span>Students</span>
                    </a>
                    <a href="{{ route('instructor.programs.index') }}" 
                       class="nav-link {{ request()->routeIs('instructor.programs.*') ? 'active' : '' }}">
                        <i class="fas fa-dumbbell"></i>
                        <span>Programs</span>
                    </a>
                    <a href="{{ route('instructor.schedule') }}" 
                       class="nav-link {{ request()->routeIs('instructor.schedule*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Schedule</span>
                    </a>
                    <a href="{{ route('instructor.profile.show') }}" 
                       class="nav-link {{ request()->routeIs('instructor.profile.*') ? 'active' : '' }}">
                        <i class="fas fa-user-cog"></i>
                        <span>Profile</span>
                    </a>
                @endauth
            </nav>

            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle" id="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Header Actions -->
            <div class="header-actions">
                @auth
                    <div class="user-menu">
                        <div class="user-avatar">
                            <i class="fas fa-user-circle"></i>
                            <span class="user-name">{{ Auth::user()->name }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="logout-form">
                            @csrf
                            <button type="submit" class="logout-btn" title="Logout">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                @endauth

                @guest
                    <div class="auth-buttons">
                        <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-outline btn-sm">Sign Up</a>
                    </div>
                @endguest
            </div>
        </div>

        <!-- Mobile Navigation -->
        <nav class="instructor-nav-mobile" id="mobile-nav">
            @auth
                <a href="{{ route('instructor.dashboard') }}" 
                   class="nav-link {{ request()->routeIs('instructor.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('instructor.students.index') }}" 
                   class="nav-link {{ request()->routeIs('instructor.students.*') ? 'active' : '' }}">
                    <i class="fas fa-user-graduate"></i>
                    <span>Students</span>
                </a>
                <a href="{{ route('instructor.programs.index') }}" 
                   class="nav-link {{ request()->routeIs('instructor.programs.*') ? 'active' : '' }}">
                    <i class="fas fa-dumbbell"></i>
                    <span>Programs</span>
                </a>
                <a href="{{ route('instructor.schedule') }}" 
                   class="nav-link {{ request()->routeIs('instructor.schedule*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Schedule</span>
                </a>
                <a href="{{ route('instructor.profile.show') }}" 
                   class="nav-link {{ request()->routeIs('instructor.profile.*') ? 'active' : '' }}">
                    <i class="fas fa-user-cog"></i>
                    <span>Profile</span>
                </a>
                <div class="mobile-logout">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn-mobile">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            @endauth
        </nav>
    </header>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="flash-message success">
            <div class="container">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="flash-message error">
            <div class="container">
                <i class="fas fa-exclamation-triangle"></i>
                {{ session('error') }}
            </div>
        </div>
    @endif

    @if (session('warning'))
        <div class="flash-message warning">
            <div class="container">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('warning') }}
            </div>
        </div>
    @endif

    <!-- Page specific content will be inserted here -->
    @yield('instructor-content')

    <!-- Mobile Navigation JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
            const mobileNav = document.getElementById('mobile-nav');
            const header = document.querySelector('.instructor-header');

            if (mobileMenuToggle && mobileNav) {
                mobileMenuToggle.addEventListener('click', function() {
                    header.classList.toggle('mobile-nav-open');
                    
                    // Toggle icon
                    const icon = this.querySelector('i');
                    if (header.classList.contains('mobile-nav-open')) {
                        icon.className = 'fas fa-times';
                    } else {
                        icon.className = 'fas fa-bars';
                    }
                });

                // Close mobile nav when clicking on a link
                const mobileNavLinks = mobileNav.querySelectorAll('.nav-link, .logout-btn-mobile');
                mobileNavLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        header.classList.remove('mobile-nav-open');
                        const icon = mobileMenuToggle.querySelector('i');
                        icon.className = 'fas fa-bars';
                    });
                });

                // Close mobile nav when clicking outside
                document.addEventListener('click', function(event) {
                    if (!header.contains(event.target) && header.classList.contains('mobile-nav-open')) {
                        header.classList.remove('mobile-nav-open');
                        const icon = mobileMenuToggle.querySelector('i');
                        icon.className = 'fas fa-bars';
                    }
                });
            }
        });
    </script>
@endsection