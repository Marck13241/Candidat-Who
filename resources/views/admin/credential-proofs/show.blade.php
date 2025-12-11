@extends('layouts.admin')

@section('title', 'Credential Proof Details')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <!-- Credential Proof Details -->
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">{{ $credentialProof->title }}</h4>
                    <small class="text-muted">Submitted {{ $credentialProof->created_at->format('M j, Y \a\t g:i A') }}</small>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Credential Type</h6>
                            <span class="badge bg-secondary fs-6">{{ $credentialProof->credential_type_label }}</span>
                        </div>
                        <div class="col-md-6">
                            <h6>Status</h6>
                            @if($credentialProof->status === 'pending')
                                <span class="badge bg-warning fs-6">Pending Verification</span>
                            @elseif($credentialProof->status === 'approved')
                                <span class="badge bg-success fs-6">Approved</span>
                            @elseif($credentialProof->status === 'rejected')
                                <span class="badge bg-danger fs-6">Rejected</span>
                            @endif
                        </div>
                    </div>

                    @if($credentialProof->description)
                        <div class="mb-4">
                            <h6>Description</h6>
                            <p class="text-muted">{{ $credentialProof->description }}</p>
                        </div>
                    @endif

                    <!-- Document Preview -->
                    <div class="mb-4">
                        <h6>Document</h6>
                        @if($credentialProof->document_path)
                            <div class="border rounded p-3 bg-light">
                                @if(in_array(pathinfo($credentialProof->document_path, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']))
                                    <img src="{{ $credentialProof->document_url }}" alt="Credential Document" class="img-fluid rounded" style="max-height: 400px;">
                                @else
                                    <div class="text-center">
                                        <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                                        <h6>PDF Document</h6>
                                        <a href="{{ $credentialProof->document_url }}" target="_blank" class="btn btn-primary">
                                            <i class="fas fa-external-link-alt"></i> View PDF
                                        </a>
                                        <a href="{{ route('admin.credential-proofs.download', $credentialProof->id) }}" class="btn btn-outline-primary">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i> No document uploaded for this credential proof.
                            </div>
                        @endif
                    </div>

                    <!-- Submitted By -->
                    <div class="mb-4">
                        <h6>Submitted By</h6>
                        @if($credentialProof->credentialable)
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        @if($credentialProof->credentialable->photo ?? false)
                                            <img src="{{ asset('storage/' . $credentialProof->credentialable->photo) }}" alt="Profile Photo" class="rounded-circle me-3" width="50" height="50">
                                        @else
                                            <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="mb-0">{{ $credentialProof->credentialable->fname }} {{ $credentialProof->credentialable->lname }}</h6>
                                            @if($credentialProof->credentialable->position ?? false)
                                                <small class="text-muted">{{ $credentialProof->credentialable->position }}</small>
                                            @endif
                                            @if($credentialProof->credentialable->email ?? false)
                                                <br><small class="text-muted">{{ $credentialProof->credentialable->email }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <span class="text-muted">User information not available</span>
                        @endif
                    </div>

                    <!-- Verification History -->
                    @if($credentialProof->status !== 'pending')
                        <div class="mb-4">
                            <h6>Verification Details</h6>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Verified By:</strong>
                                            @if($credentialProof->verifiedBy)
                                                {{ $credentialProof->verifiedBy->name ?? 'Admin' }}
                                            @else
                                                System
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Verified On:</strong>
                                            {{ $credentialProof->verified_at->format('M j, Y \a\t g:i A') }}
                                        </div>
                                    </div>
                                    @if($credentialProof->verification_notes)
                                        <div class="mt-3">
                                            <strong>Notes:</strong>
                                            <p class="text-muted">{{ $credentialProof->verification_notes }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Actions -->
            @if($credentialProof->status === 'pending')
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <!-- APPROVE FORM -->
                            <form method="POST" action="{{ route('admin.credential-proofs.approve', $credentialProof->id) }}">
                                @csrf
                                @method('PUT') <!-- IMPORTANT -->
                                <button type="submit" class="btn btn-success w-100" onclick="return confirm('Are you sure you want to approve this credential proof?')">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                            </form>

                            <button type="button" class="btn btn-danger w-100" onclick="showRejectModal()">
                                <i class="fas fa-times"></i> Reject
                            </button>
                        </div>
                    </div>
                </div>
            @elseif($credentialProof->status === 'approved')
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.credential-proofs.edit', $credentialProof->id) }}" class="btn btn-primary w-100">
                                <i class="fas fa-edit"></i> Edit Credential Proof
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Quick Stats -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">Quick Stats</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="border-end">
                                <h4 class="text-primary mb-0">{{ \App\Models\CredentialProof::where('credentialable_id', $credentialProof->credentialable_id)->where('credentialable_type', $credentialProof->credentialable_type)->count() }}</h4>
                                <small class="text-muted">Total Proofs</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border-end">
                                <h4 class="text-success mb-0">{{ \App\Models\CredentialProof::where('credentialable_id', $credentialProof->credentialable_id)->where('credentialable_type', $credentialProof->credentialable_type)->where('status', 'approved')->count() }}</h4>
                                <small class="text-muted">Approved</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <h4 class="text-warning mb-0">{{ \App\Models\CredentialProof::where('credentialable_id', $credentialProof->credentialable_id)->where('credentialable_type', $credentialProof->credentialable_type)->where('status', 'pending')->count() }}</h4>
                            <small class="text-muted">Pending</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back Button -->
    <div class="mt-4">
        <a href="{{ route('admin.credential-proofs.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Credential Proofs
        </a>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.credential-proofs.reject', $credentialProof->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Reject Credential Proof</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="verification_notes" class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="verification_notes" name="verification_notes" rows="4" placeholder="Please provide a detailed reason for rejecting this credential proof..." required></textarea>
                        <div class="form-text">This reason will be visible to the user who submitted the credential proof.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Credential Proof</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showRejectModal() {
    const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
    modal.show();

    // Focus on textarea when modal opens
    document.getElementById('rejectModal').addEventListener('shown.bs.modal', function () {
        document.getElementById('verification_notes').focus();
    });
}
</script>
@endpush
@endsection
