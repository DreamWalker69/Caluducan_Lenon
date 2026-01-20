@extends('layouts.app')

@section('title', 'Review Service Record')

@section('content')
<div class="container py-4">
    <a href="{{ route('admin.verification-queue') }}" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left me-2"></i>Back to Queue
    </a>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header-spup card-header">
                    <h5 class="mb-0"><i class="bi bi-person me-2"></i>Student Information</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="bi bi-person-fill text-success fs-1"></i>
                        </div>
                        <h4 class="mt-3 mb-1">{{ $serviceRecord->user->name }}</h4>
                        <p class="text-muted mb-0">{{ $serviceRecord->user->student_id }}</p>
                    </div>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Course:</span>
                            <strong>{{ $serviceRecord->user->course }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Year Level:</span>
                            <strong>{{ $serviceRecord->user->year_level }}</strong>
                        </li>
                        <li class="list-group-item">
                            <span>Progress:</span>
                            <div class="progress mt-2" style="height: 10px;">
                                <div class="progress-bar bg-success" style="width: {{ $serviceRecord->user->progress_percentage }}%"></div>
                            </div>
                            <small class="text-muted">{{ $serviceRecord->user->verified_hours }} / {{ $serviceRecord->user->required_hours }} hours verified</small>
                        </li>
                    </ul>

                    <hr>

                    <h6 class="text-muted mb-3">Service Details</h6>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted" width="40%">Activity:</td>
                            <td><strong>{{ $serviceRecord->activity_name }}</strong></td>
                        </tr>
                        @if($serviceRecord->description)
                        <tr>
                            <td class="text-muted">Description:</td>
                            <td>{{ $serviceRecord->description }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-muted">Service Date:</td>
                            <td>{{ $serviceRecord->service_date->format('F d, Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Hours Claimed:</td>
                            <td><span class="badge bg-primary fs-6">{{ number_format($serviceRecord->hours_rendered, 1) }} hours</span></td>
                        </tr>
                        @if($serviceRecord->location)
                        <tr>
                            <td class="text-muted">Location:</td>
                            <td>{{ $serviceRecord->location }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-muted">Submitted:</td>
                            <td>{{ $serviceRecord->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header-spup card-header">
                    <h5 class="mb-0"><i class="bi bi-image me-2"></i>Proof/Certificate</h5>
                </div>
                <div class="card-body">
                    @if($serviceRecord->proof_image)
                        <div class="text-center">
                            <a href="{{ $serviceRecord->proof_url }}" target="_blank">
                                <img src="{{ $serviceRecord->proof_url }}" 
                                     alt="Proof" 
                                     class="img-fluid shadow-sm rounded"
                                     style="max-height: 350px;">
                            </a>
                            <p class="text-muted mt-2">
                                <i class="bi bi-zoom-in me-1"></i>Click image to view full size
                            </p>
                        </div>
                    @else
                        <div class="alert alert-warning text-center">
                            <i class="bi bi-exclamation-triangle fs-1"></i>
                            <h5 class="mt-3">No Proof Uploaded</h5>
                            <p class="mb-0">The student did not upload any proof for this service record.</p>
                        </div>
                    @endif
                </div>
                <div class="card-footer">
                    @if($serviceRecord->isPending())
                        <div class="d-flex gap-2">
                            <form action="{{ route('admin.record.approve', $serviceRecord) }}" method="POST" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg w-100" onclick="return confirm('Approve this service record?')">
                                    <i class="bi bi-check-circle me-2"></i>Approve
                                </button>
                            </form>
                            <button type="button" class="btn btn-danger btn-lg flex-grow-1" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                <i class="bi bi-x-circle me-2"></i>Reject
                            </button>
                        </div>
                    @else
                        <div class="alert alert-{{ $serviceRecord->status_color }} mb-0">
                            <i class="bi bi-{{ $serviceRecord->status_icon }} me-2"></i>
                            This record has been <strong>{{ $serviceRecord->status }}</strong>
                            @if($serviceRecord->verifier)
                                by {{ $serviceRecord->verifier->name }} on {{ $serviceRecord->verified_at->format('M d, Y h:i A') }}
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
@if($serviceRecord->isPending())
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.record.reject', $serviceRecord) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-x-circle me-2"></i>Reject Service Record
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
                        <select class="form-select mb-2" id="reason_preset" onchange="document.getElementById('rejection_reason').value = this.value">
                            <option value="">Select a reason or type custom...</option>
                            <option value="Image is blurred or unreadable">Image is blurred or unreadable</option>
                            <option value="Certificate does not match the claimed activity">Certificate does not match the claimed activity</option>
                            <option value="Hours claimed exceed the certificate hours">Hours claimed exceed the certificate hours</option>
                            <option value="Missing student name on the certificate">Missing student name on the certificate</option>
                            <option value="Invalid or expired certificate">Invalid or expired certificate</option>
                            <option value="Activity not recognized as community service">Activity not recognized as community service</option>
                        </select>
                        <textarea class="form-control" 
                                  id="rejection_reason" 
                                  name="rejection_reason" 
                                  rows="3" 
                                  required
                                  placeholder="Please provide a reason for rejection..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-2"></i>Reject Record
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
