@extends('layouts.admin')

@section('title', 'Edit Running Official')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Running Official</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif



    <form action="{{ route('admin.runningofficials.update', $runningofficial->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Name Row -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">First Name</label>
                <input type="text" name="fname" class="form-control @error('fname') is-invalid @enderror" value="{{ old('fname', $runningofficial->fname) }}" required>
                @error('fname') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Middle Initial</label>
                <input type="text" name="middle_initial" class="form-control @error('middle_initial') is-invalid @enderror" value="{{ old('middle_initial', $runningofficial->middle_initial) }}" maxlength="5" placeholder="e.g., A">
                @error('middle_initial') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Last Name</label>
                <input type="text" name="lname" class="form-control @error('lname') is-invalid @enderror" value="{{ old('lname', $runningofficial->lname) }}" required>
                @error('lname') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <!-- Gender + Birthdate + Age -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-control @error('gender') is-invalid @enderror">
                    <option value="" {{ old('gender', $runningofficial->gender) == '' ? 'selected' : '' }}>Select Gender</option>
                    <option value="Male" {{ old('gender', $runningofficial->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $runningofficial->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Birthdate</label>
                <input type="date" name="birthdate" class="form-control @error('birthdate') is-invalid @enderror" value="{{ old('birthdate', $runningofficial->birthdate ? $runningofficial->birthdate->format('Y-m-d') : '') }}" @if(!$runningofficial->isVerified()) readonly @endif>
                @error('birthdate') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Age</label>
                <input type="number" name="age" class="form-control @error('age') is-invalid @enderror" value="{{ old('age', $runningofficial->age) }}" readonly>
                @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <!-- Address -->
        <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" value="{{ old('address', $runningofficial->address) }}">
        </div>

        <!-- Position + Email + Phone -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Position</label>
                <select name="position" class="form-control @error('position') is-invalid @enderror" required>
                    <option value="Barangay Captain" {{ old('position', $runningofficial->position) == 'Barangay Captain' ? 'selected' : '' }}>Barangay Captain</option>
                    <option value="Barangay Kagawad" {{ old('position', $runningofficial->position) == 'Barangay Kagawad' ? 'selected' : '' }}>Barangay Kagawad</option>
                </select>
                @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $runningofficial->email) }}" @if(!$runningofficial->isVerified()) readonly @endif>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $runningofficial->phone) }}" maxlength="20">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <!-- Platforms -->
        <div class="mb-3">
            <label class="form-label">Platforms</label>
            <div id="platform-container">
                @php
                    $platform = old('platform', $runningofficial->platform);
                    if (is_null($platform)) $platform = [];
                    if (is_string($platform)) $platform = json_decode($platform, true) ?? [];
                @endphp
                @if(count($platform) > 0)
                    @foreach($platform as $index => $item)
                        <div class="input-group mb-2 platform-item">
                            <input type="text" name="platform[]" class="form-control" value="{{ $item }}" placeholder="Enter platform">
                            <button type="button" class="btn remove-platform">Remove</button>
                        </div>
                    @endforeach
                @else
                    <div class="input-group mb-2 platform-item">
                        <input type="text" name="platform[]" class="form-control" placeholder="Enter platform">
                        <button type="button" class="btn remove-platform">Remove</button>
                    </div>
                @endif
            </div>
            <button type="button" class="btn" id="add-platform">Add Platform</button>
        </div>

        <!-- Credentials -->
        <div class="mb-3">
            <label class="form-label">Credentials</label>
            <div id="credentials-container">
                @php
                    $credentials = old('credentials', $runningofficial->credentials);
                    if (is_null($credentials)) $credentials = [];
                    if (is_string($credentials)) $credentials = json_decode($credentials, true) ?? [];
                @endphp
                @if(count($credentials) > 0)
                    @foreach($credentials as $index => $item)
                        <div class="input-group mb-2 credential-item">
                            <input type="text" name="credentials[]" class="form-control" value="{{ $item }}" placeholder="Enter credential">
                            <button type="button" class="btn remove-credential">Remove</button>
                        </div>
                    @endforeach
                @else
                    <div class="input-group mb-2 credential-item">
                        <input type="text" name="credentials[]" class="form-control" placeholder="Enter credential">
                        <button type="button" class="btn remove-credential">Remove</button>
                    </div>
                @endif
            </div>
            <button type="button" class="btn" id="add-credential">Add Credential</button>
            <div id="credentials-count" class="mt-2 text-muted">Credentials: <span id="credentials-num">0</span></div>
        </div>

        <!-- Credential Proofs Section -->
        <div class="mb-3">
            <label class="form-label">Credential Proofs</label>
            @if($runningofficial->credentialProofs->count() > 0)
                <div class="mb-3">
                    <h5>Existing Proofs</h5>
                    @foreach($runningofficial->credentialProofs as $proof)
                    <div class="card mb-2">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6>{{ $proof->title }}</h6>
                                    <p class="text-muted mb-1">{{ $proof->getCredentialTypeLabelAttribute() }}</p>
                                    @if($proof->description)
                                        <p class="mb-1">{{ $proof->description }}</p>
                                    @endif
                                    <small class="text-muted">Status: {{ $proof->getStatusLabelAttribute() }}</small>
                                </div>
                                <div>
                                    @if($proof->status === 'pending')
                                        <span class="badge bg-warning">Pending Verification</span>
                                    @elseif($proof->status === 'approved')
                                        <span class="badge bg-success">Verified</span>
                                    @elseif($proof->status === 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </div>
                            </div>
                            @if($proof->isApproved())
                                <div class="mt-2">
                                    <a href="{{ route('admin.credential-proofs.edit', $proof->id) }}" class="btn btn-sm btn-outline-primary">Edit Proof</a>
                                </div>
                            @else
                                <div class="mt-2">
                                    <small class="text-muted">Proof must be verified before editing.</small>
                                </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif

            <!-- Add New Proof Button -->
            <button type="button" class="btn btn-outline-primary" id="add-proof-btn" data-bs-toggle="modal" data-bs-target="#createCredentialProofModal">Add New Credential Proof</button>
            <div id="proof-message" class="mt-2 text-warning d-none">Add credentials first to enable adding proofs.</div>
            <div id="proofs-count" class="mt-2 text-muted">Credential Proofs: <span id="proofs-num">{{ $runningofficial->credentialProofs->count() }}</span></div>
        </div>

        <!-- Photo -->
        <div class="mb-3">
            <label class="form-label">Photo</label>
            <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror">
            @if($runningofficial->photo)
            <div class="mt-2">
                <img src="{{ asset('storage/'.$runningofficial->photo) }}" width="100" class="border rounded" alt="Current Photo">
            </div>
            @endif
        </div>

        <!-- Validation Message -->
        <div id="validation-message" class="alert alert-danger d-none"></div>

        <!-- Buttons -->
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.runningofficials.index') }}" class="btn cancel-btn">Cancel</a>
        </div>
    </form>

    <!-- Modal for Creating Credential Proof -->
    <div class="modal fade" id="createCredentialProofModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Credential Proof</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="createCredentialProofForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <!-- Hidden fields -->
                        <input type="hidden" name="credentialable_id" value="{{ $runningofficial->id }}">
                        <input type="hidden" name="credentialable_type" value="App\Models\RunningOfficial">

                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control" required>
                        </div>

                        <!-- Credential Type -->
                        <div class="mb-3">
                            <label for="credential_type" class="form-label">Credential Type <span class="text-danger">*</span></label>
                            <select name="credential_type" id="credential_type" class="form-select" required>
                                <option value="">Select a credential type</option>
                                <option value="educational_certificate">Educational Certificate</option>
                                <option value="government_id">Government ID</option>
                                <option value="professional_license">Professional License</option>
                                <option value="birth_certificate">Birth Certificate</option>
                                <option value="police_clearance">Police Clearance</option>
                                <option value="barangay_clearance">Barangay Clearance</option>
                                <option value="voters_id">Voter's ID</option>
                                <option value="tax_identification">Tax Identification</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="4"></textarea>
                        </div>

                        <!-- Document -->
                        <div class="mb-3">
                            <label for="document" class="form-label">Document <span class="text-danger">*</span></label>
                            <input type="file" name="document" id="document" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.btn { background-color: #14b8a6; color:white; border:none; }
.btn:hover { background-color: #0f766e; }
.cancel-btn, .remove-platform, .remove-credential, .remove-proof { background-color: #6b7280; color:white; border:none; }
.cancel-btn:hover, .remove-platform:hover, .remove-credential:hover, .remove-proof:hover { background-color: #4b5563; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function(){
    // Calculate Age
    const birthInput = document.querySelector('input[name="birthdate"]');
    const ageInput = document.querySelector('input[name="age"]');
    if(birthInput){
        birthInput.addEventListener('change', ()=> {
            if(!birthInput.value) return;
            const birth = new Date(birthInput.value);
            const today = new Date();
            let age = today.getFullYear() - birth.getFullYear();
            if(today.getMonth()<birth.getMonth() || (today.getMonth()===birth.getMonth() && today.getDate()<birth.getDate())) age--;
            ageInput.value = age;
        });
    }

    // Add/Remove Platform
    const platformContainer = document.getElementById('platform-container');
    document.getElementById('add-platform').addEventListener('click', ()=>{
        const newItem = platformContainer.querySelector('.platform-item').cloneNode(true);
        newItem.querySelector('input').value='';
        platformContainer.appendChild(newItem);
    });
    platformContainer.addEventListener('click', e=>{
        if(e.target.classList.contains('remove-platform')) e.target.closest('.platform-item').remove();
    });

    // Add/Remove Credential
    const credContainer = document.getElementById('credentials-container');
    document.getElementById('add-credential').addEventListener('click', ()=>{
        const newItem = credContainer.querySelector('.credential-item').cloneNode(true);
        newItem.querySelector('input').value='';
        credContainer.appendChild(newItem);
        updateCounts();
    });
    credContainer.addEventListener('click', e=>{
        if(e.target.classList.contains('remove-credential')) {
            e.target.closest('.credential-item').remove();
            updateCounts();
        }
    });

    // Update counts
    function updateCounts() {
        const credentials = document.querySelectorAll('#credentials-container .credential-item input');
        // Count only non-empty credentials
        const credentialsNum = Array.from(credentials).filter(input => input.value.trim() !== '').length;
        if (document.getElementById('credentials-num')) {
            document.getElementById('credentials-num').textContent = credentialsNum;
        }

        const proofsNum = {{ $runningofficial->credentialProofs->count() }};
        if (document.getElementById('proofs-num')) {
            document.getElementById('proofs-num').textContent = proofsNum;
        }

        // Disable/enable add proof button based on credentials
        const addProofBtn = document.getElementById('add-proof-btn');
        const proofMessage = document.getElementById('proof-message');
        if (credentialsNum === 0) {
            addProofBtn.disabled = true;
            proofMessage.classList.remove('d-none');
        } else {
            addProofBtn.disabled = false;
            proofMessage.classList.add('d-none');
        }

        // Validate
        if (credentialsNum > 0 && credentialsNum !== proofsNum) {
            const message = `Number of credentials (${credentialsNum}) must match number of credential proofs (${proofsNum}). Please add or remove proofs accordingly.`;
            if (document.getElementById('validation-message')) {
                document.getElementById('validation-message').textContent = message;
                document.getElementById('validation-message').classList.remove('d-none');
            }
        } else {
            if (document.getElementById('validation-message')) {
                document.getElementById('validation-message').classList.add('d-none');
            }
        }

        // Disable submit button if validation fails
        const submitBtn = document.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = credentialsNum > 0 && credentialsNum !== proofsNum;
        }
    }

    // Add event listeners to credential inputs to update button on input
    credContainer.addEventListener('input', function(e) {
        if (e.target.tagName === 'INPUT') {
            updateCounts();
        }
    });

    // Initial count update
    updateCounts();



    // Handle Credential Proof Form Submission
    const createForm = document.getElementById('createCredentialProofForm');
    if (createForm) {
        createForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            const headers = {
                'X-Requested-With': 'XMLHttpRequest'
            };
            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken.getAttribute('content');
            }
            fetch('{{ route("admin.credential-proofs.store") }}', {
                method: 'POST',
                body: formData,
                headers: headers
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert('Credential proof submitted successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again. Check console for details.');
            });
        });
    }
});
</script>
@endsection
