@extends('layouts.app')

@section('title', 'CES Tracker - SPUP')

@section('content')
<div class="hero-section text-center" style="padding: 5rem 0;">
    <div class="container">
        <div class="bg-white p-4 rounded-circle d-inline-block mb-4 shadow">
            <i class="bi bi-heart-pulse-fill text-success" style="font-size: 4rem;"></i>
        </div>
        <h1 class="display-4 fw-bold mb-3">Community Extension Services</h1>
        <h2 class="h4 mb-4" style="color: #FFD700;">Tracking System</h2>
        <p class="lead mb-4 opacity-75">
            Track your community service hours, submit evidence, and monitor your progress<br>
            towards completing your CES requirements.
        </p>
        
        @guest
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('login') }}" class="btn btn-light btn-lg px-4">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </a>
                <a href="{{ route('register') }}" class="btn btn-spup-gold btn-lg px-4">
                    <i class="bi bi-person-plus me-2"></i>Register
                </a>
            </div>
        @else
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}" class="btn btn-spup-gold btn-lg px-5">
                <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
            </a>
        @endguest
    </div>
</div>

<div class="container py-5">
    <!-- Features Section -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-journal-plus text-success fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Easy Logging</h5>
                    <p class="text-muted">Submit your service activities with proof in just a few clicks. Upload certificates or photos as evidence.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-speedometer2 text-warning fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Real-time Progress</h5>
                    <p class="text-muted">Track your hours with a visual progress bar. See exactly how many hours you need to complete.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-bell text-info fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Instant Notifications</h5>
                    <p class="text-muted">Get notified when your service records are verified or if they need revision.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- How It Works -->
    <div class="text-center mb-4">
        <h2 class="fw-bold text-success">How It Works</h2>
        <p class="text-muted">Simple steps to track your community service</p>
    </div>
    
    <div class="row g-4">
        <div class="col-md-3 text-center">
            <div class="position-relative">
                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;">
                    <span class="fw-bold fs-5">1</span>
                </div>
                <h6 class="fw-bold">Register</h6>
                <p class="text-muted small">Create your student account using your SPUP credentials</p>
            </div>
        </div>
        <div class="col-md-3 text-center">
            <div class="position-relative">
                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;">
                    <span class="fw-bold fs-5">2</span>
                </div>
                <h6 class="fw-bold">Log Service</h6>
                <p class="text-muted small">Submit your community service with date, hours, and proof</p>
            </div>
        </div>
        <div class="col-md-3 text-center">
            <div class="position-relative">
                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;">
                    <span class="fw-bold fs-5">3</span>
                </div>
                <h6 class="fw-bold">Get Verified</h6>
                <p class="text-muted small">CES Office reviews and approves your submission</p>
            </div>
        </div>
        <div class="col-md-3 text-center">
            <div class="position-relative">
                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;">
                    <span class="fw-bold fs-5">4</span>
                </div>
                <h6 class="fw-bold">Get Cleared</h6>
                <p class="text-muted small">Complete your hours and receive your clearance</p>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-1">
            <i class="bi bi-heart-pulse-fill text-success me-2"></i>
            CES Tracker - Community Extension Services
        </p>
        <p class="mb-0 small text-muted">
            St. Paul University Philippines &copy; {{ date('Y') }}
        </p>
    </div>
</footer>
@endsection
