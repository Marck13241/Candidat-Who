@extends('layouts.admin')

@section('title', 'Edit Credential Proof')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Edit Credential Proof</h4>
                    <small class="text-muted">Update credential proof information</small>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.credential-proofs.update', $credentialProof->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $credentialProof->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Credential Type -->
                        <div class="mb-3">
                            <label for="credential_type" class="form-label">Credential Type <span class="text-danger">*</span></label>
                            <select name="credential_type" id="credential_type" class="form-select @error('credential_type') is-invalid @enderror" required>
                                <option value="">Select a credential type</option>
                                <option value="educational_certificate" {{ old('credential_type', $credentialProof->credential_type) == 'educational_certificate' ? 'selected' : '' }}>Educational Certificate</option>
                                <option value="government_id" {{ old('credential_type', $credentialProof->credential_type) == 'government_id' ? 'selected' : '' }}>Government ID</option>
                                <option value="professional_license" {{ old('credential_type', $credentialProof->credential_type) == 'professional_license' ? 'selected' : '' }}>Professional License</option>
                                <option value="birth_certificate" {{ old('credential_type', $credentialProof->credential_type) == 'birth_certificate' ? 'selected' : '' }}>Birth Certificate</option>
                                <option value="police_clearance" {{ old('credential_type', $credentialProof->credential_type) == 'police_clearance' ? 'selected' : '' }}>Police Clearance</option>
                                <option value="barangay_clearance" {{ old('credential_type', $credentialProof->credential_type) == 'barangay_clearance' ? 'selected' : '' }}>Barangay Clearance</option>
                                <option value="voters_id" {{ old('credential_type', $credentialProof->credential_type) == 'voters_id' ? 'selected' : '' }}>Voter's ID</option>
                                <option value="tax_identification" {{ old('credential_type', $credentialProof->credential_type) == 'tax_identification' ? 'selected' : '' }}>Tax Identification</option>
                                <option value="other" {{ old('credential_type', $credentialProof->credential_type) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('credential_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                      rows="4" placeholder="Provide additional details about this credential proof...">{{ old('description', $credentialProof->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Current Document -->
                        <div class="mb-3">
                            <label class="form-label">Current Document</label>
                            <div class="border rounded p-3 bg-light">
                                @if($credentialProof->document_path)
                                    @if(in_array(pathinfo($credentialProof->document_path, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']))
                                        <div class="text-center">
                                            <img src="{{ $credentialProof->document_url }}" alt="Current Document" class="img-fluid rounded mb-2" style="max-height: 200px;">
                                            <p class="mb-0"><small class="text-muted">Current: {{ basename($credentialProof->document_path) }}</small></p>
                                        </div>
                                    @else
                                        <div class="text-center">
                                            <i class="fas fa-file-pdf fa-3x text-danger mb-2"></i>
                                            <p class="mb-0"><small class="text-muted">Current: {{ basename($credentialProof->document_path) }}</small></p>
                                            <a href="{{ $credentialProof->document_url }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                                <i class="fas fa-external-link-alt"></i> View Current Document
                                            </a>
                                        </div>
                                    @endif
                                @else
                                    <p class="text-muted mb-0">No document currently uploaded.</p>
                                @endif
                            </div>
                        </div>

                        <!-- New Document Upload -->
                        <div class="mb-3">
                            <label for="document" class="form-label">Upload New Document</label>
                            <input type="file" name="document" id="document" class="form-control @error('document') is-invalid @enderror"
                                   accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <div class="form-text">
                                Accepted formats: PDF, DOC, DOCX, JPG, JPEG, PNG. Maximum file size: 5MB.
                                <br><strong>Note:</strong> Leave blank to keep the current document.
                            </div>
                            @error('document')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status Information -->
                        <div class="mb-4">
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle"></i> Status Information</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Current Status:</strong>
                                        @if($credentialProof->status === 'pending')
                                            <span class="badge bg-warning">Pending Verification</span>
                                        @elseif($credentialProof->status === 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif($credentialProof->status === 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Submitted:</strong> {{ $credentialProof->created_at->format('M j, Y \a\t g:i A') }}
                                    </div>
                                </div>
                                @if($credentialProof->verified_at)
                                    <div class="mt-2">
                                        <strong>Last Updated:</strong> {{ $credentialProof->verified_at->format('M j, Y \a\t g:i A') }}
                                        @if($credentialProof->verifiedBy)
                                            by {{ $credentialProof->verifiedBy->name ?? 'Admin' }}
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Submitted By Information -->
                        <div class="mb-4">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h6 class="mb-0">Submitted By</h6>
                                </div>
                                <div class="card-body">
                                    @if($credentialProof->credentialable)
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
                                    @else
                                        <span class="text-muted">User information not available</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Credential Proof
                            </button>
                            <a href="{{ route('admin.credential-proofs.show', $credentialProof->id) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const titleInput = document.getElementById('title');
    const credentialTypeSelect = document.getElementById('credential_type');

    form.addEventListener('submit', function(e) {
        let isValid = true;

        // Validate title
        if (!titleInput.value.trim()) {
            titleInput.classList.add('is-invalid');
            isValid = false;
        } else {
            titleInput.classList.remove('is-invalid');
        }

        // Validate credential type
        if (!credentialTypeSelect.value) {
            credentialTypeSelect.classList.add('is-invalid');
            isValid = false;
        } else {
            credentialTypeSelect.classList.remove('is-invalid');
        }

        if (!isValid) {
            e.preventDefault();
        }
    });

    // Real-time validation
    titleInput.addEventListener('input', function() {
        if (this.value.trim()) {
            this.classList.remove('is-invalid');
        }
    });

    credentialTypeSelect.addEventListener('change', function() {
        if (this.value) {
            this.classList.remove('is-invalid');
        }
    });
});
</script>
@endpush
@endsection
