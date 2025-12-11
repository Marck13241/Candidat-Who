@extends('layouts.admin')

@section('title', 'Credential Proofs Verification')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Credential Proofs Verification</h2>
        <div>
            <span class="badge bg-info fs-6">{{ $credentialProofs->total() }} Total</span>
        </div>
    </div>

    <!-- Quick Approve Latest Proof -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Quick Approve Latest Proof</h5>
        </div>
        <div class="card-body">
            <p class="mb-3">Approve the most recent pending credential proof in the system with a single click.</p>
            <form method="POST" action="{{ route('admin.credential-proofs.approve-latest') }}">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check me-2"></i>Approve Latest Pending Proof
                </button>
            </form>
        </div>
    </div>

    <!-- Status Filter -->
    <div class="mb-4">
        <div class="btn-group" role="group">
            <a href="{{ route('admin.credential-proofs.index') }}" class="btn btn-outline-secondary {{ !request('status') && !request('show_archived') ? 'active' : '' }}">
                Active ({{ \App\Models\CredentialProof::notArchived()->count() }})
            </a>
            <a href="{{ route('admin.credential-proofs.index', ['status' => 'pending']) }}" class="btn btn-outline-warning {{ request('status') === 'pending' && !request('show_archived') ? 'active' : '' }}">
                Pending ({{ \App\Models\CredentialProof::notArchived()->where('status', 'pending')->count() }})
            </a>
            <a href="{{ route('admin.credential-proofs.index', ['status' => 'approved']) }}" class="btn btn-outline-success {{ request('status') === 'approved' && !request('show_archived') ? 'active' : '' }}">
                Approved ({{ \App\Models\CredentialProof::notArchived()->where('status', 'approved')->count() }})
            </a>
            <a href="{{ route('admin.credential-proofs.index', ['status' => 'rejected']) }}" class="btn btn-outline-danger {{ request('status') === 'rejected' && !request('show_archived') ? 'active' : '' }}">
                Rejected ({{ \App\Models\CredentialProof::notArchived()->where('status', 'rejected')->count() }})
            </a>
            <a href="{{ route('admin.credential-proofs.index', ['show_archived' => '1']) }}" class="btn btn-outline-info {{ request('show_archived') === '1' ? 'active' : '' }}">
                Archived ({{ \App\Models\CredentialProof::archived()->count() }})
            </a>
        </div>
    </div>

    <!-- Bulk Actions -->
    <div class="mb-3 d-flex gap-2">
        <form id="bulkArchiveForm" method="POST" action="{{ route('admin.credential-proofs.bulk-archive') }}">
            @csrf
            <input type="hidden" name="ids" id="bulkArchiveIds">
            <button type="submit" class="btn btn-warning">Bulk Archive</button>
        </form>

        <form id="bulkDeleteForm" method="POST" action="{{ route('admin.credential-proofs.bulk-delete') }}">
            @csrf
            <input type="hidden" name="ids" id="bulkDeleteIds">
            <button type="submit" class="btn btn-danger">Bulk Delete</button>
        </form>
    </div>

    <!-- Credential Proofs Table -->
    <div class="card">
        <div class="card-body">
            @if($credentialProofs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="selectAll" /></th>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Submitted By</th>
                                <th>Submitted For</th>
                                <th>Status</th>
                                <th>Submitted Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($credentialProofs as $proof)
                            <tr>
    <td><input type="checkbox" class="selectProof" value="{{ $proof->id }}"></td>

    <!-- Title -->
    <td>
        <strong>{{ $proof->title }}</strong>
        @if($proof->description)
            <br><small class="text-muted">{{ Str::limit($proof->description, 50) }}</small>
        @endif
    </td>

    <!-- Type -->
    <td>
    @if($proof->credentialable_type === 'App\Models\RunningOfficial')
        <span class="badge bg-primary">Running Official</span>
    @elseif($proof->credentialable_type === 'App\Models\RunningSk')
        <span class="badge bg-info">Running SK</span>
    @elseif($proof->credentialable_type === 'App\Models\CurrentSk')
        <span class="badge bg-success">Current SK</span>
    @else
        <span class="badge bg-secondary">{{ class_basename($proof->credentialable_type) }}</span>
    @endif
    </td>


    <!-- Submitted By -->
    <td>
        <div class="mt-1">
            <small class="text-muted">
                {{ $proof->status === 'approved' && $proof->verification_notes === 'Auto-approved by superadmin.' ? 'Superadmin' : 'Admin' }}
            </small>
        </div>
    </td>

    <!-- Submitted For -->
    <td>
        @if($proof->credentialable)
            @php
                $firstName = $proof->credentialable->fname ?? $proof->credentialable->first_name ?? null;
                $lastName  = $proof->credentialable->lname ?? $proof->credentialable->last_name ?? null;
            @endphp

            <strong>{{ $firstName }} {{ $lastName }}</strong>

            @if($proof->credentialable->position ?? false)
                @if($proof->credentialable_type === 'App\Models\Official')
                    <br><small class="text-muted">Former {{ $proof->credentialable->position }}</small>
                @else
                    <br><small class="text-muted">{{ $proof->credentialable->position }}</small>
                @endif
            @endif
        @else
            @if($proof->submitted_for_name)
                <strong>{{ $proof->submitted_for_name }}</strong>
                @if($proof->submitted_for_position)
                    <br><small class="text-muted">{{ $proof->submitted_for_position }}</small>
                @endif
            @else
                <span class="text-muted">N/A</span>
            @endif
        @endif
    </td>

    <!-- Status -->
    <td>
        @if($proof->status === 'pending')
            <span class="badge bg-warning">Pending</span>
            <br><small class="text-muted">This proof must be verified by a <strong>Superadmin</strong>.</small>

        @elseif($proof->status === 'approved')
            <span class="badge bg-success">Approved</span>
            @if($proof->verified_at)
                <br><small class="text-success">✓ {{ $proof->verified_at->format('M j, Y') }}</small>
            @endif

        @elseif($proof->status === 'rejected')
            <span class="badge bg-danger">Rejected</span>
            @if($proof->verified_at)
                <br><small class="text-danger">✗ {{ $proof->verified_at->format('M j, Y') }}</small>
            @endif
        @endif
    </td>

    <!-- Submitted Date -->
    <td>
        {{ $proof->created_at->format('M j, Y') }}
        <br><small class="text-muted">{{ $proof->created_at->diffForHumans() }}</small>
    </td>

    <!-- Actions -->
    <td>
        <div class="btn-group" role="group">
            <a href="{{ route('admin.credential-proofs.show', $proof->id) }}" class="btn btn-sm btn-outline-primary px-6">
                <i class="fas fa-eye me-1"></i> View
            </a>

            <div class="dropdown">
                <button class="btn btn-sm btn-outline-primary dropdown-toggle"
                        type="button"
                        id="actionsDropdown{{ $proof->id }}"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <i class="fas fa-cogs me-1"></i> Actions
                </button>

                <ul class="dropdown-menu" aria-labelledby="actionsDropdown{{ $proof->id }}">

                    @if($proof->status === 'pending')
                        <li>
                            <form action="{{ route('admin.credential-proofs.approve', $proof->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="dropdown-item text-success">
                                    <i class="fas fa-check me-1"></i> Approve
                                </button>
                            </form>
                        </li>

                        <li>
                            <button type="button" class="dropdown-item text-danger" onclick="rejectProof({{ $proof->id }})">
                                <i class="fas fa-times me-1"></i> Reject with Notes
                            </button>
                        </li>

                        <li><hr class="dropdown-divider"></li>
                    @endif

                </ul>
            </div>
        </div>
    </td>
</tr>

                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $credentialProofs->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>

            @else
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Credential Proofs Found</h5>
                    <p class="text-muted">
                        @if(request('show_archived'))
                            No archived credential proofs found.
                            <br><small>Archived proofs will appear here when you archive them from the main view.</small>
                        @elseif(request('status'))
                            No {{ request('status') }} credential proofs found.
                        @else
                            No credential proofs have been submitted yet.
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Credential Proof</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="verification_notes" class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="verification_notes" name="verification_notes" rows="4" placeholder="Please provide a reason for rejecting this credential proof..." required></textarea>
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
function rejectProof(proofId) {
    const form = document.getElementById('rejectForm');
    form.action = "{{ route('admin.credential-proofs.reject', ':id') }}".replace(':id', proofId);

    const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
    modal.show();
}

document.getElementById('rejectModal').addEventListener('shown.bs.modal', function () {
    document.getElementById('verification_notes').focus();
});

// Select All Checkbox
document.getElementById('selectAll').addEventListener('change', function() {
    document.querySelectorAll('.selectProof').forEach(cb => cb.checked = this.checked);
});

function getSelectedIds() {
    return Array.from(document.querySelectorAll('.selectProof:checked')).map(cb => cb.value);
}

// Bulk Archive
document.getElementById('bulkArchiveForm').addEventListener('submit', function(e) {
    const ids = getSelectedIds();
    if(ids.length === 0) {
        e.preventDefault();
        alert('Please select at least one credential proof to archive.');
        return false;
    }
    document.getElementById('bulkArchiveIds').value = ids.join(',');
});

// Bulk Delete
document.getElementById('bulkDeleteForm').addEventListener('submit', function(e) {
    const ids = getSelectedIds();
    if(ids.length === 0) {
        e.preventDefault();
        alert('Please select at least one credential proof to delete.');
        return false;
    }
    document.getElementById('bulkDeleteIds').value = ids.join(',');
});
</script>
@endpush

@push('styles')
<style>
/* --- Centered Pagination Wrapper --- */
.d-flex.justify-content-center {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 25px;
}

/* --- Pagination Container --- */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

/* --- Page Buttons --- */
.pagination .page-item .page-link {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 8px 14px !important;
    min-width: 38px !important;
    border-radius: 8px !important;
    font-weight: 500 !important;
    font-size: 0.95rem !important;
    border: 1px solid #dee2e6 !important;
    color: #0d6efd !important;
    background: #fff !important;
    transition: all 0.2s ease-in-out !important;
}

/* --- Active Page --- */
.pagination .page-item.active .page-link {
    background-color: #0d6efd !important;
    border-color: #0d6efd !important;
    color: #fff !important;
    box-shadow: 0 0 6px rgba(13, 110, 253, 0.4) !important;
}

/* --- Disabled Page --- */
.pagination .page-item.disabled .page-link {
    background-color: #f8f9fa !important;
    color: #adb5bd !important;
    pointer-events: none !important;
    border-color: #dee2e6 !important;
}

/* --- Hover --- */
.pagination .page-item:not(.disabled) .page-link:hover {
    background-color: #e9ecef !important;
    color: #0d6efd !important;
    border-color: #adb5bd !important;
    transform: translateY(-1px);
}

/* --- Remove Chevron Arrows --- */
.pagination .page-link svg {
    display: none !important;
}

/* --- Mobile --- */
@media (max-width: 576px) {
    .pagination .page-item .page-link {
        padding: 6px 10px !important;
        font-size: 0.85rem !important;
        min-width: 32px !important;
    }
}

/* Fix positioning and spacing */
.pagination .page-link {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 4px !important;
    line-height: 1 !important;
    padding: 6px 12px !important;
    min-width: 36px !important;
    border-radius: 6px !important;
}

/* Center the entire pagination */
.pagination {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    margin-top: 1rem !important;
}
</style>
@endpush

@endsection
