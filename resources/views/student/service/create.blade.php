@extends('layouts.app')

@section('title', 'Log New Service')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Back Button -->
            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
            </a>
            
            <div class="card shadow-sm">
                <div class="card-header-spup card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-plus-circle me-2"></i>Log New Service
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('student.service.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="activity_name" class="form-label">
                                Activity Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('activity_name') is-invalid @enderror" 
                                   id="activity_name" 
                                   name="activity_name" 
                                   value="{{ old('activity_name') }}" 
                                   required
                                   placeholder="e.g., Tree Planting at Brgy. San Juan">
                            @error('activity_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3"
                                      placeholder="Describe the service activity you participated in...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="service_date" class="form-label">
                                    Date of Service <span class="text-danger">*</span>
                                </label>
                                <input type="date" 
                                       class="form-control @error('service_date') is-invalid @enderror" 
                                       id="service_date" 
                                       name="service_date" 
                                       value="{{ old('service_date') }}" 
                                       max="{{ date('Y-m-d') }}"
                                       required>
                                @error('service_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="hours_rendered" class="form-label">
                                    Hours Rendered <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" 
                                           class="form-control @error('hours_rendered') is-invalid @enderror" 
                                           id="hours_rendered" 
                                           name="hours_rendered" 
                                           value="{{ old('hours_rendered') }}" 
                                           min="0.5" 
                                           max="12" 
                                           step="0.5"
                                           required
                                           placeholder="e.g., 4">
                                    <span class="input-group-text">hours</span>
                                </div>
                                <small class="text-muted">Minimum 0.5, Maximum 12 hours per day</small>
                                @error('hours_rendered')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="location" class="form-label">Location</label>
                            <input type="text" 
                                   class="form-control @error('location') is-invalid @enderror" 
                                   id="location" 
                                   name="location" 
                                   value="{{ old('location') }}"
                                   placeholder="e.g., Brgy. San Juan, Tuguegarao City">
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label for="proof_image" class="form-label">
                                Upload Proof/Certificate <span class="text-danger">*</span>
                            </label>
                            <input type="file" 
                                   class="form-control @error('proof_image') is-invalid @enderror" 
                                   id="proof_image" 
                                   name="proof_image" 
                                   accept="image/jpeg,image/png,image/jpg"
                                   required>
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Accepted formats: JPG, JPEG, PNG. Max size: 5MB
                            </small>
                            @error('proof_image')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            
                            <!-- Image Preview -->
                            <div id="imagePreview" class="mt-3" style="display: none;">
                                <img id="previewImg" src="" class="img-thumbnail" style="max-height: 200px;">
                            </div>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="bi bi-lightbulb me-2"></i>
                            <strong>Tip:</strong> Make sure your proof image is clear and shows:
                            <ul class="mb-0 mt-2">
                                <li>Certificate of Participation/Completion</li>
                                <li>Activity photo with you visible</li>
                                <li>Signed attendance sheet</li>
                            </ul>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-spup btn-lg flex-grow-1">
                                <i class="bi bi-send me-2"></i>Submit for Verification
                            </button>
                            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary btn-lg">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Image preview
    document.getElementById('proof_image').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        
        if (e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(e.target.files[0]);
        } else {
            preview.style.display = 'none';
        }
    });
</script>
@endpush
