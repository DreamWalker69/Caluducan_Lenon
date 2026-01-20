@extends('layouts.app')

@section('title', 'Verification Queue')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">
                <i class="bi bi-list-check text-warning me-2"></i>Verification Queue
            </h2>
            <p class="text-muted mb-0">Review and process pending service records</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    @if($pendingRecords->count() > 0)
        <div class="row">
            @foreach($pendingRecords as $record)
                <div class="col-12 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="row">
                                <!-- Left Side: Student Details -->
                                <div class="col-md-6 border-end">
                                    <h6 class="text-muted mb-3">
                                        <i class="bi bi-person me-2"></i>Student Information
                                    </h6>
                                    <div class="mb-3">
                                        <strong class="fs-5">{{ $record->user->name }}</strong>
                                        <br>
                                        <span class="badge bg-secondary">{{ $record->user->student_id }}</span>
                                        <span class="badge bg-info">{{ $record->user->course }}</span>
                                        <span class="badge bg-light text-dark">{{ $record->user->year_level }}</span>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <small class="text-muted">Current Progress:</small>
                                        <div class="progress mt-1" style="height: 8px;">
                                            <div class="progress-bar bg-success" style="width: {{ $record->user->progress_percentage }}%"></div>
                                        </div>
                                        <small class="text-muted">{{ $record->user->verified_hours }} / {{ $record->user->required_hours }} hours</small>
                                    </div>
                                    
                                    <hr>
                                    
                                    <h6 class="text-muted mb-3">
                                        <i class="bi bi-journal me-2"></i>Service Details
                                    </h6>
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td class="text-muted" width="40%">Activity:</td>
                                            <td><strong>{{ $record->activity_name }}</strong></td>
                                        </tr>
                                        @if($record->description)
                                            <tr>
                                                <td class="text-muted">Description:</td>
                                                <td>{{ $record->description }}</td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td class="text-muted">Date:</td>
                                            <td>{{ $record->service_date->format('F d, Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Hours Claimed:</td>
                                            <td><span class="badge bg-primary fs-6">{{ number_format($record->hours_rendered, 1) }} hours</span></td>
                                        </tr>
                                        @if($record->location)
                                            <tr>
                                                <td class="text-muted">Location:</td>
                                                <td>{{ $record->location }}</td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td class="text-muted">Submitted:</td>
                                            <td>{{ $record->created_at->format('M d, Y h:i A') }}</td>
                                        </tr>
                                    </table>
                                </div>
                                
                                <!-- Right Side: Proof Preview -->
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-3">
                                        <i class="bi bi-image me-2"></i>Proof/Certificate
                                    </h6>
                                    @if($record->proof_image)
                                        <div class="text-center mb-3">
                                            <a href="{{ $record->proof_url }}" target="_blank">
                                                <img src="{{ $record->proof_url }}" 
                                                     alt="Proof" 
                                                     class="proof-preview shadow-sm"
                                                     style="max-height: 250px;">
                                            </a>
                                            <br>
                                            <small class="text-muted">Click image to view full size</small>
                                        </div>
                                    @else
                                        <div class="alert alert-warning">
                                            <i class="bi bi-exclamation-triangle me-2"></i>
                                            No proof image uploaded
                                        </div>
                                    @endif
                                    
                                    <!-- Action Buttons -->
                                    <div class="d-flex gap-2 mt-4">
                                        <form action="{{ route('admin.record.approve', $record) }}" method="POST" class="flex-grow-1">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-lg w-100" onclick="return confirm('Approve this service record?')">
                                                <i class="bi bi-check-circle me-2"></i>Approve
                                            </button>
                                        </form>
                                        <button type="button" 
                                                class="btn btn-danger btn-lg flex-grow-1" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#rejectModal{{ $record->id }}">
                                            <i class="bi bi-x-circle me-2"></i>Reject
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Reject Modal -->
                <div class="modal fade" id="rejectModal{{ $record->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.record.reject', $record) }}" method="POST">
                                @csrf
                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title">
                                        <i class="bi bi-x-circle me-2"></i>Reject Service Record
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p>You are about to reject the service record for:</p>
                                    <p><strong>{{ $record->user->name }}</strong> - {{ $record->activity_name }}</p>
                                    
                                    <div class="mb-3">
                                        <label for="rejection_reason" class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
                                        <select class="form-select mb-2" id="reason_preset{{ $record->id }}" onchange="setReason({{ $record->id }})">
                                            <option value="">Select a reason or type custom...</option>
                                            <option value="Image is blurred or unreadable">Image is blurred or unreadable</option>
                                            <option value="Certificate does not match the claimed activity">Certificate does not match the claimed activity</option>
                                            <option value="Hours claimed exceed the certificate hours">Hours claimed exceed the certificate hours</option>
                                            <option value="Missing student name on the certificate">Missing student name on the certificate</option>
                                            <option value="Invalid or expired certificate">Invalid or expired certificate</option>
                                            <option value="Activity not recognized as community service">Activity not recognized as community service</option>
                                        </select>
                                        <textarea class="form-control" 
                                                  id="rejection_reason{{ $record->id }}" 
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
            @endforeach
        </div>
        
        {{ $pendingRecords->links() }}
    @else
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-check-circle text-success" style="font-size: 5rem;"></i>
                <h3 class="mt-4 text-success">All Clear!</h3>
                <p class="text-muted fs-5">There are no pending service records to review.</p>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-spup btn-lg mt-3">
                    <i class="bi bi-arrow-left me-2"></i>Return to Dashboard
                </a>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
function setReason(id) {
    const preset = document.getElementById('reason_preset' + id);
    const textarea = document.getElementById('rejection_reason' + id);
    if (preset.value) {
        textarea.value = preset.value;
    }
}
</script>
@endpush
@endsection
