@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="text-center mb-4">
                <div class="bg-white p-4 rounded-circle d-inline-block shadow">
                    <i class="bi bi-heart-pulse-fill text-success" style="font-size: 3rem;"></i>
                </div>
                <h2 class="mt-3 text-success fw-bold">CES Tracker</h2>
                <p class="text-muted">Student Registration</p>
            </div>
            
            <div class="card shadow border-0">
                <div class="card-header-spup card-header text-center py-3">
                    <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Create Account</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       required 
                                       autofocus
                                       placeholder="Juan Dela Cruz">
                            </div>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="student_id" class="form-label">Student ID</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                <input type="text" 
                                       class="form-control @error('student_id') is-invalid @enderror" 
                                       id="student_id" 
                                       name="student_id" 
                                       value="{{ old('student_id') }}" 
                                       required
                                       placeholder="2024-00001">
                            </div>
                            @error('student_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="course" class="form-label">Course/Program</label>
                                <select class="form-select @error('course') is-invalid @enderror" 
                                        id="course" 
                                        name="course" 
                                        required>
                                    <option value="">Select Course</option>
                                    <option value="BSIT" {{ old('course') == 'BSIT' ? 'selected' : '' }}>BS Information Technology</option>
                                    <option value="BSCS" {{ old('course') == 'BSCS' ? 'selected' : '' }}>BS Computer Science</option>
                                    <option value="BSN" {{ old('course') == 'BSN' ? 'selected' : '' }}>BS Nursing</option>
                                    <option value="BSBA" {{ old('course') == 'BSBA' ? 'selected' : '' }}>BS Business Administration</option>
                                    <option value="BSA" {{ old('course') == 'BSA' ? 'selected' : '' }}>BS Accountancy</option>
                                    <option value="BEED" {{ old('course') == 'BEED' ? 'selected' : '' }}>Bachelor of Elementary Education</option>
                                    <option value="BSED" {{ old('course') == 'BSED' ? 'selected' : '' }}>Bachelor of Secondary Education</option>
                                    <option value="BSCrim" {{ old('course') == 'BSCrim' ? 'selected' : '' }}>BS Criminology</option>
                                    <option value="BSHM" {{ old('course') == 'BSHM' ? 'selected' : '' }}>BS Hospitality Management</option>
                                    <option value="BSTM" {{ old('course') == 'BSTM' ? 'selected' : '' }}>BS Tourism Management</option>
                                </select>
                                @error('course')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="year_level" class="form-label">Year Level</label>
                                <select class="form-select @error('year_level') is-invalid @enderror" 
                                        id="year_level" 
                                        name="year_level" 
                                        required>
                                    <option value="">Select</option>
                                    <option value="1st Year" {{ old('year_level') == '1st Year' ? 'selected' : '' }}>1st Year</option>
                                    <option value="2nd Year" {{ old('year_level') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                                    <option value="3rd Year" {{ old('year_level') == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                                    <option value="4th Year" {{ old('year_level') == '4th Year' ? 'selected' : '' }}>4th Year</option>
                                </select>
                                @error('year_level')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required
                                       placeholder="your.email@spup.edu.ph">
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       required
                                       placeholder="••••••••">
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" 
                                       class="form-control" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       required
                                       placeholder="••••••••">
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-spup btn-lg">
                                <i class="bi bi-person-plus me-2"></i>Create Account
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-light text-center py-3">
                    <span class="text-muted">Already have an account?</span>
                    <a href="{{ route('login') }}" class="text-success fw-bold ms-1">Sign in here</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
