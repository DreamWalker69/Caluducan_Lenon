<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CES Tracker') - SPUP</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --spup-green: #006633;
            --spup-gold: #FFD700;
            --spup-green-light: #008844;
            --spup-green-dark: #004422;
        }
        
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        
        .navbar-spup {
            background: linear-gradient(135deg, var(--spup-green) 0%, var(--spup-green-dark) 100%);
        }
        
        .navbar-spup .navbar-brand,
        .navbar-spup .nav-link {
            color: white !important;
        }
        
        .navbar-spup .nav-link:hover {
            color: var(--spup-gold) !important;
        }
        
        .btn-spup {
            background-color: var(--spup-green);
            border-color: var(--spup-green);
            color: white;
        }
        
        .btn-spup:hover {
            background-color: var(--spup-green-dark);
            border-color: var(--spup-green-dark);
            color: white;
        }
        
        .btn-spup-gold {
            background-color: var(--spup-gold);
            border-color: var(--spup-gold);
            color: var(--spup-green-dark);
            font-weight: 600;
        }
        
        .btn-spup-gold:hover {
            background-color: #e6c200;
            border-color: #e6c200;
            color: var(--spup-green-dark);
        }
        
        .card-header-spup {
            background: linear-gradient(135deg, var(--spup-green) 0%, var(--spup-green-light) 100%);
            color: white;
        }
        
        .progress-spup .progress-bar {
            background: linear-gradient(90deg, var(--spup-green) 0%, var(--spup-gold) 100%);
        }
        
        .badge-pending {
            background-color: #ffc107;
            color: #212529;
        }
        
        .badge-verified {
            background-color: #198754;
            color: white;
        }
        
        .badge-rejected {
            background-color: #dc3545;
            color: white;
        }
        
        .sidebar {
            min-height: calc(100vh - 56px);
            background: white;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        
        .sidebar .nav-link {
            color: #333;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            margin: 0.25rem 0.5rem;
        }
        
        .sidebar .nav-link:hover {
            background-color: rgba(0, 102, 51, 0.1);
            color: var(--spup-green);
        }
        
        .sidebar .nav-link.active {
            background-color: var(--spup-green);
            color: white;
        }
        
        .fab-container {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 1000;
        }
        
        .fab {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        
        .stat-card {
            border: none;
            border-radius: 1rem;
            transition: transform 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            font-size: 0.7rem;
        }
        
        .proof-preview {
            max-width: 100%;
            max-height: 400px;
            object-fit: contain;
            border-radius: 0.5rem;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(0, 102, 51, 0.05);
        }

        .hero-section {
            background: linear-gradient(135deg, var(--spup-green) 0%, var(--spup-green-dark) 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-spup sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="bi bi-heart-pulse-fill me-2"></i>
                CES Tracker
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        @if(auth()->user()->isStudent())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('student.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item position-relative">
                                <a class="nav-link" href="{{ route('student.notifications') }}">
                                    <i class="bi bi-bell me-1"></i> Notifications
                                    @if(auth()->user()->unread_notifications_count > 0)
                                        <span class="badge bg-danger notification-badge">
                                            {{ auth()->user()->unread_notifications_count }}
                                        </span>
                                    @endif
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.verification-queue') }}">
                                    <i class="bi bi-list-check me-1"></i> Verification Queue
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.students') }}">
                                    <i class="bi bi-people me-1"></i> Students
                                </a>
                            </li>
                        @endif
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><span class="dropdown-item-text text-muted small">{{ auth()->user()->role }}</span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Main Content -->
    @yield('content')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>
