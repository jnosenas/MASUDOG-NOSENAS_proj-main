@extends('skeleton.layout')

@section('title', $title ?? 'FitClub Admin')

@push('styles')
    <!-- Page-specific admin styles -->
    <style>
        /* Admin-specific customizations */
        .admin-header {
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
        .admin-nav-desktop {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
        }

        /* Mobile Navigation */
        .admin-nav-mobile {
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

        /* Admin-specific badges */
        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: var(--space-xs);
            padding: var(--space-xs) var(--space-sm);
            background: var(--primary);
            color: white;
            border-radius: var(--radius-sm);
            font-size: var(--font-size-xs);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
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

            .admin-nav-desktop {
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

            .admin-nav-desktop {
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

            .mobile-nav-open .admin-nav-mobile {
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
    <!-- Admin Header -->
    <header class="admin-header">
        <div class="header-content">
            <div class="logo">
                <a href="{{ route('admin.dashboard') }}">FitClub Admin</a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="admin-nav-desktop">
                @auth
                    <a href="{{ route('admin.dashboard') }}" 
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.users') }}" 
                       class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Users</span>
                    </a>
                    <a href="{{ route('admin.programs.index') }}" 
                       class="nav-link {{ request()->routeIs('admin.programs*') ? 'active' : '' }}">
                        <i class="fas fa-dumbbell"></i>
                        <span>Programs</span>
                    </a>
                    <a href="{{ route('admin.exercises.index') }}"
                       class="nav-link {{ request()->routeIs('admin.exercises*') ? 'active' : '' }}">
                        <i class="fas fa-list"></i>
                        <span>Exercises</span>
                    </a>
                    <a href="{{ route('admin.pending-payments') }}"
                       class="nav-link {{ request()->routeIs('admin.pending-payments') ? 'active' : '' }}">
                        <i class="fas fa-clock"></i>
                        <span>Pending Payments</span>
                        @php
                            $pendingCount = \App\Models\UserSubscription::withPendingPayments()->count();
                        @endphp
                        @if($pendingCount > 0)
                            <span class="badge bg-warning text-dark" style="margin-left: 4px; font-size: 0.7em;">{{ $pendingCount }}</span>
                        @endif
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
                            <i class="fas fa-user-shield"></i>
                            <div class="admin-badge">
                                <i class="fas fa-shield-alt"></i>
                                <span>ADMIN</span>
                            </div>
                        </div>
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
        <nav class="admin-nav-mobile" id="mobile-nav">
            @auth
                <a href="{{ route('admin.dashboard') }}" 
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.users') }}" 
                   class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
                <a href="{{ route('admin.programs.index') }}" 
                   class="nav-link {{ request()->routeIs('admin.programs*') ? 'active' : '' }}">
                    <i class="fas fa-dumbbell"></i>
                    <span>Programs</span>
                </a>
                <a href="{{ route('admin.exercises.index') }}" 
                   class="nav-link {{ request()->routeIs('admin.exercises*') ? 'active' : '' }}">
                    <i class="fas fa-list"></i>
                    <span>Exercises</span>
                </a>
                <a href="{{ route('dashboard') }}" 
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Site</span>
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
    @yield('admin-content')

    <!-- Mobile Navigation JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
            const mobileNav = document.getElementById('mobile-nav');
            const header = document.querySelector('.admin-header');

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