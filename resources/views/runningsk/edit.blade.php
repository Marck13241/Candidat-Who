@extends('layouts.admin')

@section('title', 'Edit Running SK Official')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Running SK Official</h2>

    {{-- Session Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Verification Warning -->
    @if(!$runningsk->isVerified())
        <div class="alert alert-warning">
            ⚠️ This official's profile must be verified by the superadmin before updates are allowed.
        </div>
    @endif



    <form action="{{ route('admin.runningsk.update', $runningsk->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Name Row -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">First Name</label>
                <input type="text" name="fname" class="form-control @error('fname') is-invalid @enderror" value="{{ old('fname', $runningsk->fname) }}" required>
                @error('fname') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Middle Initial</label>
                <input type="text" name="middle_initial" class="form-control @error('middle_initial') is-invalid @enderror" value="{{ old('middle_initial', $runningsk->middle_initial) }}" maxlength="5" placeholder="e.g., A">
                @error('middle_initial') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Last Name</label>
                <input type="text" name="lname" class="form-control @error('lname') is-invalid @enderror" value="{{ old('lname', $runningsk->lname) }}" required>
                @error('lname') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <!-- Gender + Birthdate + Age -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-control @error('gender') is-invalid @enderror">
                    <option value="" {{ old('gender', $runningsk->gender) == '' ? 'selected' : '' }}>Select Gender</option>
                    <option value="Male" {{ old('gender', $runningsk->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $runningsk->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Birthdate</label>
                <input type="date" name="birthdate" class="form-control @error('birthdate') is-invalid @enderror" value="{{ old('birthdate', $runningsk->birthdate ? $runningsk->birthdate->format('Y-m-d') : '') }}">
                @error('birthdate') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Age</label>
                <input type="number" name="age" class="form-control @error('age') is-invalid @enderror" value="{{ old('age', $runningsk->age) }}" readonly>
                @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <!-- Address -->
        <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $runningsk->address) }}">
            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <!-- Position + Email + Phone -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Position</label>
                <select name="position" class="form-control @error('position') is-invalid @enderror" required>
                    <option value="SK Chairperson" {{ old('position', $runningsk->position) == 'SK Chairperson' ? 'selected' : '' }}>SK Chairperson</option>
                    <option value="SK Kagawad" {{ old('position', $runningsk->position) == 'SK Kagawad' ? 'selected' : '' }}>SK Kagawad</option>
                </select>
                @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $runningsk->email) }}" @if(!$runningsk->isVerified()) readonly @endif>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $runningsk->phone) }}" maxlength="20">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>


        <!-- Platforms -->
        <div class="mb-3">
            <label class="form-label">Platforms</label>
            <div id="platform-container">
                @php
                    $platform = old('platform', $runningsk->platform);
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
                    $credentials = old('credentials', $runningsk->credentials);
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
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Upload supporting documents for your credentials. These will be verified by administrators before being displayed publicly.
            </div>

            <!-- Existing Credential Proofs -->
            @if($runningsk->credentialProofs->count() > 0)
                <div class="mb-3">
                    <h6>Current Credential Proofs:</h6>
                    @foreach($runningsk->credentialProofs as $proof)
                        <div class="card mb-2">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="card-title">{{ $proof->title }}</h6>
                                        <p class="card-text small text-muted">{{ $proof->credential_type_label }}</p>
                                        @if($proof->description)
                                            <p class="card-text">{{ $proof->description }}</p>
                                        @endif
                                        <span class="badge bg-{{ $proof->status_color }}">{{ $proof->status_label }}</span>
                                        @if($proof->isPending())
                                            <small class="text-warning d-block">⏳ Awaiting admin verification</small>
                                        @elseif($proof->isApproved())
                                            <small class="text-success d-block">✅ Verified on {{ $proof->verified_at->format('M j, Y') }}</small>
                                        @elseif($proof->isRejected())
                                            <small class="text-danger d-block">❌ Rejected: {{ $proof->verification_notes }}</small>
                                        @endif
                                    </div>
                                    <div>
                                        <a href="{{ $proof->document_url }}" target="_blank" class="btn btn-sm btn-outline-primary me-1">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteCredentialProof({{ $proof->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Add New Credential Proof Button -->
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#createCredentialProofModal">Add New Credential Proof</button>
            <div id="proofs-count" class="mt-2 text-muted">Credential Proofs: <span id="proofs-num">{{ $runningsk->credentialProofs->count() }}</span></div>

            <!-- Hidden container for new proof submissions -->
            <div id="new-credential-proofs" style="display: none;"></div>
        </div>

        <!-- Photo Row -->
        <div class="mb-3">
            <label class="form-label">Photo</label>
            <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror">
            @error('photo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if($runningsk->photo)
                <div class="mt-2">
                    <label class="form-label small text-muted">Current Photo:</label>
                    <img src="{{ asset('storage/' . $runningsk->photo) }}" width="100" class="border rounded" alt="Current Photo">
                    <p class="small text-muted">Upload a new photo to replace the current one.</p>
                </div>
            @endif
        </div>

        <!-- Validation Message -->
        <div id="validation-message" class="alert alert-danger d-none"></div>

        <!-- Buttons Row -->
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('admin.runningsk.index') }}" class="btn cancel-btn">Cancel</a>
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
                        <input type="hidden" name="credentialable_id" value="{{ $runningsk->id }}">
                        <input type="hidden" name="credentialable_type" value="App\Models\RunningSk">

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

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Age calculation
    const birthdateInput = document.querySelector('input[name="birthdate"]');
    const ageInput = document.querySelector('input[name="age"]');
    if (birthdateInput) {
        birthdateInput.addEventListener('change', function() {
            const birth = new Date(this.value);
            const today = new Date();
            let age = today.getFullYear() - birth.getFullYear();
            const monthDiff = today.getMonth() - birth.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) age--;
            ageInput.value = age;
        });
    }

    // Dynamic fields management
    function updateRemoveButtons(container, selector) {
        const items = container.querySelectorAll(selector);
        const totalItems = container.querySelectorAll('.platform-item, .credential-item').length;
        items.forEach(btn => btn.style.display = totalItems > 1 ? 'block' : 'none');
    }

    // Add/Remove Platform
    const platformContainer = document.getElementById('platform-container');
    if (platformContainer) {
        document.getElementById('add-platform').addEventListener('click', ()=>{
            const newItem = platformContainer.querySelector('.platform-item').cloneNode(true);
            newItem.querySelector('input').value='';
            platformContainer.appendChild(newItem);
        });
        platformContainer.addEventListener('click', e=>{
            if(e.target.classList.contains('remove-platform')) e.target.closest('.platform-item').remove();
        });
    }

    function updateValidation() {
        const credentialInputs = document.querySelectorAll('#credentials-container .credential-item input');
        const credentialsNum = Array.from(credentialInputs).filter(input => input.value.trim() !== '').length;
        const proofsNum = {{ $runningsk->credentialProofs->count() }};

        if (document.getElementById('credentials-num')) {
            document.getElementById('credentials-num').textContent = credentialsNum;
        }

        if (document.getElementById('proofs-num')) {
            document.getElementById('proofs-num').textContent = proofsNum;
        }

        // Disable Add New Credential Proof button if no credentials
        const addProofBtn = document.querySelector('button[data-bs-target="#createCredentialProofModal"]');
        if (addProofBtn) {
            addProofBtn.disabled = credentialsNum === 0;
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



    // Add/Remove Credential
    const credContainer = document.getElementById('credentials-container');
    if (credContainer) {
        document.getElementById('add-credential').addEventListener('click', ()=>{
            const newItem = credContainer.querySelector('.credential-item').cloneNode(true);
            newItem.querySelector('input').value='';
            credContainer.appendChild(newItem);
            updateValidation();
        });
        credContainer.addEventListener('click', e=>{
            if(e.target.classList.contains('remove-credential')) {
                e.target.closest('.credential-item').remove();
                updateValidation();
            }
        });

        // Update on input change
        credContainer.addEventListener('input', e=>{
            if(e.target.tagName === 'INPUT') {
                updateValidation();
            }
        });
    }

    // Initial validation
    updateValidation();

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

// Credential Proof Functions
let proofCounter = 0;

function addCredentialProof() {
    proofCounter++;
    const container = document.getElementById('new-credential-proofs');

    const proofHtml = `
        <div class="card mb-3" id="proof-${proofCounter}">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">New Credential Proof #${proofCounter}</h6>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeCredentialProof(${proofCounter})">
                    <i class="fas fa-trash"></i> Remove
                </button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Title</label>
                        <input type="text" name="proofs[${proofCounter}][title]" class="form-control" placeholder="e.g., College Diploma, Driver's License" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Credential Type</label>
                        <select name="proofs[${proofCounter}][type]" class="form-control" required>
                            <option value="">Select Type</option>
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
                </div>
                <div class="mb-3">
                    <label class="form-label">Description (Optional)</label>
                    <textarea name="proofs[${proofCounter}][description]" class="form-control" rows="2" placeholder="Brief description of the credential"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Document File</label>
                    <input type="file" name="proofs[${proofCounter}][document]" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                    <small class="text-muted">Accepted formats: PDF, DOC, DOCX, JPG, JPEG, PNG (Max: 5MB)</small>
                </div>
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', proofHtml);
    container.style.display = 'block';
}

function removeCredentialProof(counter) {
    const proofElement = document.getElementById(`proof-${counter}`);
    if (proofElement) {
        proofElement.remove();
    }

    // Hide container if no proofs left
    const container = document.getElementById('new-credential-proofs');
    if (container.children.length === 0) {
        container.style.display = 'none';
    }
}
</script>

<style>
    .btn { background-color: #14b8a6; color:white; border:none; }
    .btn:hover { background-color: #0f766e; }
    .cancel-btn, .remove-platform, .remove-credential, .remove-proof { background-color: #6b7280; color:white; border:none; }
    .cancel-btn:hover, .remove-platform:hover, .remove-credential:hover, .remove-proof:hover { background-color: #4b5563; }
</style>
@endsection