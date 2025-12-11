@extends('layouts.admin')

@section('title', 'Add Running Official')

@section('content')
<div class="container">
    <h2 class="mb-4">Add Running Official</h2>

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

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form id="runningOfficialForm" action="{{ route('admin.runningofficials.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Former Official Dropdown -->
        <div class="mb-3">
            <label class="form-label">Load Former Official Data (Optional)</label>
            <select id="formerOfficialSelect" class="form-control">
                <option value="">Select Former Official</option>
                @foreach(collect(\App\Models\Official::where('position', 'like', 'Former%')->get())->unique(function ($item) {
                    return $item->fname . ' ' . $item->middle_initial . ' ' . $item->lname;
                }) as $former)
                    <option value="{{ $former->id }}" data-info='{{ json_encode([
                        "fname" => $former->fname,
                        "middle_initial" => $former->middle_initial,
                        "lname" => $former->lname,
                        "gender" => $former->gender,
                        "birthdate" => $former->birthdate,
                        "age" => $former->age,
                        "address" => $former->address,
                        "position" => $former->position,
                        "email" => $former->email,
                        "phone" => $former->phone,
                        "platform" => $former->platform,
                        "credentials" => $former->credentials,
                        "photo" => $former->photo,
                        "credentialProofs" => $former->credentialProofs->where('status', 'approved')->map(function($proof) {
                            return [
                                "title" => $proof->title,
                                "type" => $proof->credential_type,
                                "description" => $proof->description,
                                "document_path" => $proof->document_path
                            ];
                        })->toArray()
                    ]) }}'>{{ $former->fname }} {{ $former->middle_initial }} {{ $former->lname }} ({{ $former->position }})</option>
                @endforeach
            </select>
            <small class="text-muted">Selecting a former official will populate the form with their saved information.</small>
        </div>

        <!-- Name Row -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">First Name</label>
                <input type="text" name="fname" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Middle Initial</label>
                <input type="text" name="middle_initial" class="form-control" maxlength="5" placeholder="e.g., A">
            </div>
            <div class="col-md-4">
                <label class="form-label">Last Name</label>
                <input type="text" name="lname" class="form-control" required>
            </div>
        </div>

        <!-- Gender + Birthdate + Age Row -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Birthdate</label>
                <input type="date" name="birthdate" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Age</label>
                <input type="number" class="form-control" disabled>
                <input type="hidden" name="age" value="">
            </div>
        </div>

        <!-- Address Row -->
        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="2"></textarea>
        </div>

        <!-- Position + Email + Phone Row -->
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Position</label>
                <select name="position" class="form-control" required>
                    <option value="Barangay Captain">Barangay Captain</option>
                    <option value="Barangay Kagawad">Kagawad</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" maxlength="20">
            </div>
        </div>

        <!-- Platforms Section -->
        <div class="mb-3">
            <label class="form-label">Platforms</label>
            <div id="platforms-container">
                <div class="input-group mb-2 platform-item">
                    <input type="text" name="platform[]" class="form-control" placeholder="Enter platform">
                    <button type="button" class="btn btn-outline-danger remove-platform" style="display: none;">Remove</button>
                </div>
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm" id="add-platform">Add Platform</button>
        </div>

        <!-- Credentials Section -->
        <div class="mb-3">
            <label class="form-label">Credentials</label>
            <div id="credentials-container">
                <div class="input-group mb-2 credential-item">
                    <input type="text" name="credentials[]" class="form-control" placeholder="Enter credential">
                    <button type="button" class="btn btn-outline-danger remove-platform" style="display: none;">Remove</button>
                </div>
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm" id="add-credential">Add Credential</button>
        </div>

        <!-- ✅ Fixed Credential Proofs Section -->
        <div class="mb-3">
            <label class="form-label">Credential Proofs</label>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Upload supporting documents for your credentials. These will be verified by administrators before being displayed publicly.
            </div>

            <!-- First Credential Proof (index 0) -->
            <div class="card mb-3 proof-card">
                <div class="card-header">
                    <h6 class="mb-0">Credential Proof #1</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Title</label>
                            <input type="text" name="proofs[0][title]" class="form-control" placeholder="e.g., College Diploma, Driver's License" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Credential Type</label>
                            <select name="proofs[0][type]" class="form-control" required>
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
                        <textarea name="proofs[0][description]" class="form-control" rows="2" placeholder="Brief description of the credential"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Document File</label>
                        <input type="file" name="proofs[0][document]" class="form-control" accept=".pdf" required>
                        <small class="text-muted">Accepted formats: PDF only</small>
                    </div>
                    <div class="text-end mt-2">
                        <button type="button" class="btn remove-proof" style="display: none;">Remove</button>
                    </div>
                </div>
            </div>

            <!-- Container for dynamically added proofs -->
            <div id="additionalProofs"></div>

            <button type="button" class="btn btn-secondary" id="addProof">+ Add Another Credential Proof</button>
            <div id="proof-message" class="mt-2 text-warning d-none">Add credentials first to enable adding proofs.</div>
        </div>

        <!-- Photo Row -->
        <div class="mb-3">
            <label class="form-label">Photo</label>
            <input type="file" name="photo" class="form-control">
        </div>

        <!-- Buttons Row -->
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('admin.runningofficials.index') }}" class="btn" style="background-color: #808080; color: white;">Cancel</a>
        </div>
    </form>

    <div id="formMessages" class="mt-3"></div>
</div>

<!-- Success Modal -->
<div id="successModal" class="modal fade" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center">
        <h4 class="mb-3">✅ Success!</h4>
        <p class="mb-4" id="successMessage"></p>
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Running Officials Create Form JavaScript loaded');
    const birthdateInput = document.querySelector('input[name="birthdate"]');
    const ageInput = document.querySelector('input[disabled]');
    const ageHidden = document.querySelector('input[type="hidden"][name="age"]');

    function calculateAge(birthdate) {
        if (!birthdate) return '';
        const today = new Date();
        const birth = new Date(birthdate);
        let age = today.getFullYear() - birth.getFullYear();
        const monthDiff = today.getMonth() - birth.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
            age--;
        }
        return age;
    }

    birthdateInput.addEventListener('change', function() {
        const age = calculateAge(this.value);
        ageInput.value = age;
        ageHidden.value = age;
    });

    // Former Official Dropdown Handler
    const formerOfficialSelect = document.getElementById('formerOfficialSelect');
    formerOfficialSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const data = JSON.parse(selectedOption.getAttribute('data-info'));
            // Populate form fields
            document.querySelector('input[name="fname"]').value = data.fname || '';
            document.querySelector('input[name="middle_initial"]').value = data.middle_initial || '';
            document.querySelector('input[name="lname"]').value = data.lname || '';
            document.querySelector('select[name="gender"]').value = data.gender || '';
            // Format birthdate to yyyy-MM-dd format for date input
            if (data.birthdate) {
                const birthdate = new Date(data.birthdate);
                document.querySelector('input[name="birthdate"]').value = birthdate.toISOString().split('T')[0];
            } else {
                document.querySelector('input[name="birthdate"]').value = '';
            }
            document.querySelector('input[name="age"]').value = data.age || '';
            document.querySelector('input[disabled]').value = data.age || '';
            document.querySelector('textarea[name="address"]').value = data.address || '';
            document.querySelector('select[name="position"]').value = data.position || '';
            document.querySelector('input[name="email"]').value = data.email || '';
            document.querySelector('input[name="phone"]').value = data.phone || '';

            // Handle platforms
            const platformsContainer = document.getElementById('platforms-container');
            platformsContainer.innerHTML = '';
            if (data.platform && Array.isArray(data.platform)) {
                data.platform.forEach(platform => {
                    const item = document.createElement('div');
                    item.className = 'input-group mb-2 platform-item';
                    item.innerHTML = `
                        <input type="text" name="platform[]" class="form-control" value="${platform}" placeholder="Enter platform">
                        <button type="button" class="btn btn-outline-danger remove-platform" style="display: none;">Remove</button>
                    `;
                    platformsContainer.appendChild(item);
                });
            } else {
                const item = document.createElement('div');
                item.className = 'input-group mb-2 platform-item';
                item.innerHTML = `
                    <input type="text" name="platform[]" class="form-control" placeholder="Enter platform">
                    <button type="button" class="btn btn-outline-danger remove-platform" style="display: none;">Remove</button>
                `;
                platformsContainer.appendChild(item);
            }

            // Handle credentials
            const credentialsContainer = document.getElementById('credentials-container');
            credentialsContainer.innerHTML = '';
            if (data.credentials && Array.isArray(data.credentials)) {
                data.credentials.forEach(credential => {
                    const item = document.createElement('div');
                    item.className = 'input-group mb-2 credential-item';
                    item.innerHTML = `
                        <input type="text" name="credentials[]" class="form-control" value="${credential}" placeholder="Enter credential">
                        <button type="button" class="btn btn-outline-danger remove-credential" style="display: none;">Remove</button>
                    `;
                    credentialsContainer.appendChild(item);
                });
            } else {
                const item = document.createElement('div');
                item.className = 'input-group mb-2 credential-item';
                item.innerHTML = `
                    <input type="text" name="credentials[]" class="form-control" placeholder="Enter credential">
                    <button type="button" class="btn btn-outline-danger remove-credential" style="display: none;">Remove</button>
                `;
                credentialsContainer.appendChild(item);
            }

            updateRemoveButtons(platformsContainer, 'button');
            updateRemoveButtons(credentialsContainer, 'button');

            // Handle photo (show message if exists)
            if (data.photo) {
                const photoInput = document.querySelector('input[name="photo"]');
                const photoLabel = photoInput.previousElementSibling;
                photoLabel.innerHTML = 'Photo <small class="text-info">(Former photo available: ' + data.photo + ')</small>';
            }

            // Handle credential proofs
            const additionalProofs = document.getElementById('additionalProofs');
            additionalProofs.innerHTML = '';
            if (data.credentialProofs && Array.isArray(data.credentialProofs)) {
                data.credentialProofs.forEach((proof, index) => {
                    const proofHtml = `
                        <div class="card mb-3 proof-card">
                            <div class="card-header">
                                <h6 class="mb-0">Credential Proof #${index + 2}</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="proofs[${index + 1}][title]" class="form-control" value="${proof.title}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Credential Type</label>
                                        <select name="proofs[${index + 1}][type]" class="form-control" required>
                                            <option value="">Select Type</option>
                                            <option value="educational_certificate" ${proof.type === 'educational_certificate' ? 'selected' : ''}>Educational Certificate</option>
                                            <option value="government_id" ${proof.type === 'government_id' ? 'selected' : ''}>Government ID</option>
                                            <option value="professional_license" ${proof.type === 'professional_license' ? 'selected' : ''}>Professional License</option>
                                            <option value="birth_certificate" ${proof.type === 'birth_certificate' ? 'selected' : ''}>Birth Certificate</option>
                                            <option value="police_clearance" ${proof.type === 'police_clearance' ? 'selected' : ''}>Police Clearance</option>
                                            <option value="barangay_clearance" ${proof.type === 'barangay_clearance' ? 'selected' : ''}>Barangay Clearance</option>
                                            <option value="voters_id" ${proof.type === 'voters_id' ? 'selected' : ''}>Voter's ID</option>
                                            <option value="tax_identification" ${proof.type === 'tax_identification' ? 'selected' : ''}>Tax Identification</option>
                                            <option value="other" ${proof.type === 'other' ? 'selected' : ''}>Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description (Optional)</label>
                                    <textarea name="proofs[${index + 1}][description]" class="form-control" rows="2">${proof.description || ''}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Document File</label>
                                    <input type="file" name="proofs[${index + 1}][document]" class="form-control" accept=".pdf">
                                    <small class="text-muted">Former document: ${proof.document_path}</small>
                                </div>
                                <div class="text-end mt-2">
                                    <button type="button" class="btn remove-proof" style="display: none;">Remove</button>
                                </div>
                            </div>
                        </div>
                    `;
                    additionalProofs.insertAdjacentHTML('beforeend', proofHtml);
                });
                proofIndex = data.credentialProofs.length + 1;
            } else {
                proofIndex = 1;
            }

            updateProofButton();
            updateRemoveProofButtons();
        }
    });

    // Dynamic fields management
    function updateRemoveButtons(container, selector) {
        const items = container.querySelectorAll(selector);
        const totalItems = container.querySelectorAll('.platform-item, .credential-item').length;
        items.forEach((btn) => btn.style.display = totalItems > 1 ? 'block' : 'none');
    }

    // Platforms
    const addPlatformBtn = document.getElementById('add-platform');
    const platformsContainer = document.getElementById('platforms-container');
    addPlatformBtn.addEventListener('click', function() {
        const newItem = platformsContainer.querySelector('.platform-item').cloneNode(true);
        newItem.querySelector('input').value = '';
        newItem.querySelector('button').style.display = 'none';
        platformsContainer.appendChild(newItem);
        updateRemoveButtons(platformsContainer, 'button');
    });

    platformsContainer.addEventListener('click', function(e) {
        if (e.target.tagName === 'BUTTON' && e.target.textContent === 'Remove') {
            e.target.closest('.platform-item').remove();
            updateRemoveButtons(platformsContainer, 'button');
        }
    });

    // Credentials
    const addCredentialBtn = document.getElementById('add-credential');
    const credentialsContainer = document.getElementById('credentials-container');
    addCredentialBtn.addEventListener('click', function() {
        const newItem = credentialsContainer.querySelector('.credential-item').cloneNode(true);
        newItem.querySelector('input').value = '';
        newItem.querySelector('button').style.display = 'none';
        credentialsContainer.appendChild(newItem);
        updateRemoveButtons(credentialsContainer, 'button');
    });

    credentialsContainer.addEventListener('click', function(e) {
        if (e.target.tagName === 'BUTTON' && e.target.textContent === 'Remove') {
            e.target.closest('.credential-item').remove();
            updateRemoveButtons(credentialsContainer, 'button');
            updateProofButton();
        }
    });

    // Function to update proof button based on credentials
    function updateProofButton() {
        const credentials = document.querySelectorAll('#credentials-container .credential-item input');
        // Count only non-empty credentials
        const credentialsNum = Array.from(credentials).filter(input => input.value.trim() !== '').length;
        const addProofBtn = document.getElementById('addProof');
        const proofMessage = document.getElementById('proof-message');
        if (credentialsNum === 0) {
            addProofBtn.disabled = true;
            proofMessage.classList.remove('d-none');
        } else {
            addProofBtn.disabled = false;
            proofMessage.classList.add('d-none');
        }
    }

    // Add event listeners to credential inputs to update button on input
    credentialsContainer.addEventListener('input', function(e) {
        if (e.target.tagName === 'INPUT') {
            updateProofButton();
        }
    });

    // Initial call
    updateProofButton();
    updateRemoveProofButtons();
});

// Credential Proof Add Button
let proofIndex = 1;
document.getElementById('addProof').addEventListener('click', function () {
    const container = document.getElementById('additionalProofs');
    const proofHtml = `
        <div class="card mb-3 proof-card">
            <div class="card-header">
                <h6 class="mb-0">Credential Proof #${proofIndex + 1}</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Title</label>
                        <input type="text" name="proofs[${proofIndex}][title]" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Credential Type</label>
                        <select name="proofs[${proofIndex}][type]" class="form-control" required>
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
                    <textarea name="proofs[${proofIndex}][description]" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Document File</label>
                    <input type="file" name="proofs[${proofIndex}][document]" class="form-control" accept=".pdf" required>
                </div>
                <div class="text-end mt-2">
                    <button type="button" class="btn remove-proof" style="display: none;">Remove</button>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', proofHtml);
    proofIndex++;
    updateRemoveProofButtons();
});

// AJAX form submission
const form = document.getElementById('runningOfficialForm');
const formMessages = document.getElementById('formMessages');
const submitButton = form.querySelector('button[type="submit"]');

if (form) {
    console.log('Form found, attaching submit listener');
    form.addEventListener('submit', function(e) {
        console.log('Form submit event triggered');
        e.preventDefault();

        // Prevent multiple submissions
        if (submitButton.disabled) {
            console.log('Form already submitting, ignoring duplicate submission');
            return;
        }

        // Disable submit button and show loading state
        submitButton.disabled = true;
        const originalText = submitButton.innerHTML;
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...';

        formMessages.innerHTML = '';
        const formData = new FormData(form);

        console.log('Submitting form via AJAX...');

        // Add timeout to the fetch request
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 60000); // 60 second timeout

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
            },
            body: formData,
            signal: controller.signal
        })
        .then(response => {
            console.log('Response received:', response);
            if (!response.ok) {
                // If response is not ok, try to get the response text
                return response.text().then(text => {
                    throw new Error(`HTTP ${response.status}: ${text}`);
                });
            }
            return response.json();
        })
        .then(data => {
            console.log('Data received:', data);
            if (data.success) {
                formMessages.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                if (data.redirect) {
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1500);
                }
            } else if (data.errors) {
                // Handle Laravel validation errors
                let errorMessages = [];
                for (let field in data.errors) {
                    errorMessages.push(data.errors[field].join('<br>'));
                }
                formMessages.innerHTML = `<div class="alert alert-danger">${errorMessages.join('<br>')}</div>`;
            } else {
                let alertClass = 'alert-danger';
                if (data.type === 'warning') {
                    alertClass = 'alert-warning';
                }
                formMessages.innerHTML = `<div class="alert ${alertClass}">${data.message || 'An error occurred.'}</div>`;
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            // Check if it's a redirect or authentication error
            if (error.message.includes('HTTP 419') || error.message.includes('HTTP 302') || error.message.includes('redirect')) {
                formMessages.innerHTML = `<div class="alert alert-danger">Your session has expired or you are not authorized. Please refresh the page and try again.</div>`;
            } else {
                formMessages.innerHTML = `<div class="alert alert-danger">An error occurred while submitting the form. Please check your input and try again.</div>`;
            }
        });
    });
} else {
    console.error('Form with id "runningOfficialForm" not found');
}

// Function to reindex proof cards
function reindexProofs() {
    const cards = document.querySelectorAll('.proof-card');
    cards.forEach((card, index) => {
        card.querySelector('h6').textContent = `Credential Proof #${index + 1}`;
        const title = card.querySelector('input[name*="title"]');
        const type = card.querySelector('select[name*="type"]');
        const desc = card.querySelector('textarea[name*="description"]');
        const doc = card.querySelector('input[type="file"][name*="document"]');
        if (title) title.name = `proofs[${index}][title]`;
        if (type) type.name = `proofs[${index}][type]`;
        if (desc) desc.name = `proofs[${index}][description]`;
        if (doc) doc.name = `proofs[${index}][document]`;
    });
}

// Function to update remove button visibility for proofs
function updateRemoveProofButtons() {
    const buttons = document.querySelectorAll('.remove-proof');
    const proofCards = document.querySelectorAll('.proof-card');
    const display = proofCards.length > 1 ? 'inline-block' : 'none';
    buttons.forEach(btn => btn.style.display = display);
}

// Event delegation for removing proof cards
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-proof')) {
        e.preventDefault();
        const card = e.target.closest('.proof-card');
        if (card) {
            card.remove();
            reindexProofs();
            updateRemoveProofButtons();
        }
    }
});
</script>

<style>
    .btn { background-color: #14b8a6; color:white; border:none; }
    .btn:hover { background-color: #0f766e; }
    .cancel-btn, .remove-platform, .remove-credential, .remove-proof { background-color: #6b7280; color:white; border:none; }
    .cancel-btn:hover, .remove-platform:hover, .remove-credential:hover, .remove-proof:hover { background-color: #4b5563; }
</style>
@endsection
