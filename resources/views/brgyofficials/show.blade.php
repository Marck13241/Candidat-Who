@php
    // Determine layout
    $isAdmin = str_starts_with(request()->route()->getName(), 'admin.') ||
               auth('admin')->check() ||
               str_contains(request()->path(), 'admin');
    $isUser = auth('web')->check() && !$isAdmin;
    $layout = $isAdmin ? 'layouts.admin' : ($isUser ? 'layouts.user' : 'layouts.guest');

    // Platforms
    $platform = $official->platform;
    if (is_string($platform)) {
        $platform = json_decode($platform, true);
        if (is_string($platform)) $platform = json_decode($platform, true);
    }
    if (!is_array($platform)) $platform = [];

    // Credentials
    $credentials = $official->credentials;
    if (is_string($credentials)) {
        $credentials = json_decode($credentials, true);
        if (is_string($credentials)) $credentials = json_decode($credentials, true);
    }
    if (!is_array($credentials)) $credentials = [];

    // Goals / Description
    $goals = $official->description
             ? array_filter(array_map('trim', explode("\n", $official->description)))
             : [];

    // Feedback stats
    $verifiedFeedbacks = $official->feedbacks->where('verified', true);
    $totalFeedbacks = $verifiedFeedbacks->count();
    $averageRating = $verifiedFeedbacks->avg('rating') ?? 0;
    $ratingDistribution = [
        5 => $verifiedFeedbacks->where('rating', 5)->count(),
        4 => $verifiedFeedbacks->where('rating', 4)->count(),
        3 => $verifiedFeedbacks->where('rating', 3)->count(),
        2 => $verifiedFeedbacks->where('rating', 2)->count(),
        1 => $verifiedFeedbacks->where('rating', 1)->count(),
    ];
@endphp

@extends($layout)  

@section('title', 'Barangay Official Details')

@section('content')
<div class="container">
    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color: #14b8a6;">Barangay Official Details</h1>
        <p class="text-muted">Detailed information about the barangay official.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="background-color: #f8f9fa;">
                <div class="card-body text-center">
                    <!-- Back Button -->
                        <div class="text-start mb-4">
                            @if(auth('web')->check() || auth('admin')->check())
                                @if(str_starts_with(request()->route()->getName(), 'admin.'))
                                <a href="{{ route('admin.brgyofficials.index') }}" class="btn btn-outline-primary">
                                @else
                                <a href="{{ route('brgyofficials.index') }}" class="btn btn-outline-primary">
                                @endif
                            @else
                            <a href="{{ route('landing') }}" class="btn btn-outline-primary" style="border-color: #14b8a6; color: #14b8a6;"   onmouseover="this.style.backgroundColor='#14b8a6'; this.style.color='#fff';"
   onmouseout="this.style.backgroundColor=''; this.style.color='#14b8a6';">
                            @endif
                                <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                    </div>

                        <!-- Error Messages -->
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

                    <!-- Photo -->
                    <img src="{{ $official->photo ? asset('storage/'.$official->photo) : 'https://via.placeholder.com/200' }}"
                         alt="Official Photo"
                         class="rounded-md"
                         style="width: 200px; height: 200px; object-fit: cover;">

                    <!-- Name -->
                    <h3 class="card-title fw-bold mb-3" style="color: #14b8a6;">
                        {{ $official->fname }} {{ $official->middle_initial ? $official->middle_initial . ' ' : '' }}{{ $official->lname }}
                    </h3>

                    <!-- Position & Age -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Position</h6>
                            <p class="fw-bold">{{ $official->position ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Age</h6>
                            <p class="fw-bold">{{ $official->age ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <!-- Gender & Birthdate -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">Gender</h6>
                            <p class="fw-bold">{{ $official->gender ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Birthdate</h6>
                            <p class="fw-bold">{{ $official->birthdate ? \Carbon\Carbon::parse($official->birthdate)->format('M d, Y') : 'N/A' }}</p>
                        </div>
                    </div>

                    <!-- Address -->
                    @if($official->address)
                    <div class="mb-4">
                        <h6 class="text-muted">Address</h6>
                        <p class="fw-bold">{{ $official->address }}</p>
                    </div>
                    @endif

                    <!-- Contact -->
                    @if($official->phone || $official->email)
                    <div class="mb-4">
                        <h6 class="text-muted">Contact Information</h6>
                        @if($official->phone)
                        <p class="mb-1"><i class="fas fa-phone" style="color: #14b8a6;"></i> {{ $official->phone }}</p>
                        @endif
                        @if($official->email)
                        <p class="mb-1"><i class="fas fa-envelope" style="color: #14b8a6;"></i> {{ $official->email }}</p>
                        @endif
                    </div>
                    @endif

                    <!-- Platforms -->
                    @if(count($platform) > 0)
                    <div class="mb-4">
                        <button class="btn btn-link text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#platformCollapse" aria-expanded="false">
                            <h6 class="mb-0" style="color: #14b8a6;"><i class="fas fa-chevron-down me-2"></i>Platforms</h6>
                        </button>
                        <div class="collapse" id="platformCollapse">
                            <div class="mt-2 text-dark">
                                <ul class="list-unstyled">
                                    @foreach($platform as $item)
                                        @if(!empty($item))
                                            <li>• {{ $item }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Credentials -->
                    @if(!empty($credentials))
                    <div class="mb-4">
                        <button class="btn btn-link p-0 text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#credentialsCollapse{{ $official->id }}" aria-expanded="false">
                            <h6 class="mb-0" style="color: #14b8a6;"><i class="fas fa-chevron-down me-2"></i>Credentials</h6>
                        </button>
                        <div class="collapse" id="credentialsCollapse{{ $official->id }}">
                            <div class="mt-3">
                                <ul class="list-unstyled">
                                    @foreach($credentials as $credential)
                                        @if(!empty($credential))
                                            <li class="mb-1">• {{ $credential }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Credential Proofs -->
                    @if($official->credentialProofs && $official->credentialProofs->count() > 0)
                    <div class="mb-4">
                        <button class="btn btn-link p-0 text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#proofsCollapse{{ $official->id }}" aria-expanded="false">
                            <h6 class="mb-0" style="color: #14b8a6;"><i class="fas fa-chevron-down me-2"></i>Credential Proofs</h6>
                        </button>
                        <div class="collapse" id="proofsCollapse{{ $official->id }}">
                            <div class="mt-3">
                                <ul class="list-unstyled">
                                    @foreach($official->credentialProofs as $proof)
                                        <li class="mb-2">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>{{ $proof->title }}</strong> - {{ $proof->credential_type }}
                                                    @if($proof->status === 'approved')
                                                        <span class="badge bg-success">Approved</span>
                                                    @elseif($proof->status === 'pending')
                                                        <span class="badge bg-warning">Pending</span>
                                                    @else
                                                        <span class="badge bg-danger">Rejected</span>
                                                    @endif
                                                </div>
                                                @if($proof->document_path)
                                                <a href="{{ route('credential-proofs.download', $proof->id) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                                    <i class="fas fa-download"></i> View
                                                </a>
                                                @endif
                                            </div>
                                            @if($proof->description)
                                                <small class="text-muted">{{ $proof->description }}</small>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Goals / Description -->
                    @if(count($goals) > 0)
                    <div class="mb-4">
                        <h6 class="mb-2" style="color: #14b8a6;">Goals / Platform Ideas:</h6>
                        <ul class="list-unstyled ps-3">
                            @foreach($goals as $goal)
                                @if(!empty($goal))
                                    <li>• {{ $goal }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Create Poll Section (Admin Only) -->
                    @auth('admin')
                    <div class="mb-4">
                        <h6 class="text-muted mb-3">Create Poll for this Candidate</h6>
                        <form action="{{ route('admin.polls.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="feedbackable_type" value="{{ get_class($official) }}">
                            <input type="hidden" name="feedbackable_id" value="{{ $official->id }}">

                            <div class="mb-3">
                                <label for="question" class="form-label">Poll Question</label>
                                <input type="text" class="form-control" id="question" name="question" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Poll Options</label>
                                <div id="options-container">
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" name="options[]" placeholder="Option 1" required>
                                        <button type="button" class="btn btn-danger remove-option" disabled>
                                            <i class="fas fa-minus"></i>
                                        </button>
                                    </div>
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" name="options[]" placeholder="Option 2" required>
                                        <button type="button" class="btn btn-danger remove-option" disabled>
                                            <i class="fas fa-minus"></i>
                                        </button>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-success btn-sm" id="add-option">
                                    <i class="fas fa-plus"></i> Add Option
                                </button>
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Create Poll
                            </button>
                        </form>
                    </div>
                    @endauth

                    <!-- Feedback Section -->
                    <div class="mb-4">
                        <h6 class="mb-3" style="color: #14b8a6;">Community Feedback</h6>

                        <!-- Feedback Stats -->
                        <div id="feedback-stats" class="mb-3">
                            <div class="text-center">
                                <div class="spinner-border spinner-border-sm text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <small class="text-muted">Loading feedback statistics...</small>
                            </div>
                        </div>

                        <!-- All Feedback -->
                        <div id="feedback-list">
                            <div class="text-center">
                                <div class="spinner-border spinner-border-sm text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <small class="text-muted">Loading feedback...</small>
                            </div>
                        </div>
                    </div>

                    <!-- Feedback Form -->
                    @auth('web')
                    <div class="mb-4">
                        <h6 class="mb-3" style="color: #14b8a6;">Submit Your Feedback:</h6>
                        <form id="feedbackForm" method="POST" action="{{ route('feedback.store') }}">
                            @csrf
                            <input type="hidden" name="feedbackable_type" value="{{ get_class($official) }}">
                            <input type="hidden" name="feedbackable_id" value="{{ $official->id }}">
                            <div class="mb-3">
                                <label class="form-label">Your Feedback</label>
                                <textarea name="message" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rating (1-5 stars)</label>
                                <select name="rating" class="form-select" required>
                                    <option value="">Select rating</option>
                                    <option value="5">★★★★★ (5) - Excellent</option>
                                    <option value="4">★★★★☆ (4) - Very Good</option>
                                    <option value="3">★★★☆☆ (3) - Good</option>
                                    <option value="2">★★☆☆☆ (2) - Fair</option>
                                    <option value="1">★☆☆☆☆ (1) - Poor</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Feedback</button>
                        </form>
                    </div>
                    @endauth

                    <!-- Footer Note -->
                    <div class="mt-5 p-4 text-center rounded" style="background-color: #e6f2ff;">
                        <h5 class="fw-bold mb-1" style="color: #14b8a6;">Serving the People</h5>
                        <p class="mb-0">Our officials are committed to making our barangay a better place for everyone.</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- Success Modal -->
<div id="successModal" class="modal fade" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center">
        <h4 class="mb-3">✅ Success!</h4>
        <p class="mb-4">{{ session('success') }}</p>
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

@push('styles')
<style>
.btn-custom {
    background-color: #14b8a6;
    color: #ffffff;
    padding: 10px 25px;
    border-radius: 25px;
    border: none;
    transition: all 0.3s;
}
.btn-custom:hover {
    background-color: #0f8f82;
    color: #ffffff;
    transform: scale(1.05);
}
.btn-custom-outline {
    border: 1px solid #14b8a6;
    color: #14b8a6;
    background-color: transparent;
    padding: 10px 25px;
    border-radius: 25px;
    transition: all 0.3s;
}
.btn-custom-outline:hover {
    background-color: #14b8a6;
    color: #ffffff;
}

h1, h3, h6 {
    color: #14b8a6;
}
.fas, .fa-star {
    color: #14b8a6;
}
.feedback-link {
    color: #14b8a6;
    text-decoration: none;
}
.feedback-link:hover {
    color: #0f8f82;
    text-decoration: underline;
}
</style>
@endpush

@push('scripts')
<script>
const loginRoute = '{{ route("user.login") }}';
const registerRoute = '{{ route("user.register") }}';

document.addEventListener('DOMContentLoaded', function() {
    // Success modal for feedback submission
    @if(session('success'))
        setTimeout(function() {
            $('#successModal').modal('show');
        }, 100);
    @endif

    // ✅ Toggle chevron icons based on collapse state
    document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(button => {
        const icon = button.querySelector('i');
        const target = document.querySelector(button.getAttribute('data-bs-target'));

        if (target && icon) {
            target.addEventListener('show.bs.collapse', () => {
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            });

            target.addEventListener('hide.bs.collapse', () => {
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            });
        }
    });

    // ✅ Load feedback stats and list
    loadFeedbackData();
    loadPolls();

    // ✅ Poll creation functionality
    document.getElementById('add-option')?.addEventListener('click', function() {
        const container = document.getElementById('options-container');
        const optionCount = container.querySelectorAll('.input-group').length;
        const newOption = document.createElement('div');
        newOption.className = 'input-group mb-2';
        newOption.innerHTML = `
            <input type="text" class="form-control" name="options[]" placeholder="Option ${optionCount + 1}" required>
            <button type="button" class="btn btn-danger remove-option">
                <i class="fas fa-minus"></i>
            </button>
        `;
        container.appendChild(newOption);
        updateRemoveButtons();
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-option') || e.target.closest('.remove-option')) {
            e.target.closest('.input-group').remove();
            updateRemoveButtons();
        }
    });

    function updateRemoveButtons() {
        const options = document.querySelectorAll('#options-container .input-group');
        options.forEach((option, index) => {
            const removeBtn = option.querySelector('.remove-option');
            if (options.length > 2) {
                removeBtn.disabled = false;
            } else {
                removeBtn.disabled = true;
            }
        });
    }

    function loadFeedbackData() {
        const candidateId = {{ $official->id }};
        const candidateType = 'brgyofficial';

        fetch(`/api/feedback/${candidateType}/${candidateId}/stats`)
            .then(response => response.json())
            .then(data => {
                displayFeedbackStats(data);
                if (data.total_feedbacks === 0) {
                    document.getElementById('feedback-list').innerHTML = '<p class="text-muted small">No feedback available.</p>';
                } else {
                    document.getElementById('feedback-list').innerHTML = `
                        <div class="text-center">
                            <div class="spinner-border spinner-border-sm text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <small class="text-muted">Loading feedback...</small>
                        </div>
                    `;
                    fetch(`/api/feedback/${candidateType}/${candidateId}`)
                        .then(response => response.json())
                        .then(data => displayFeedbackList(data))
                        .catch(() => {
                            document.getElementById('feedback-list').innerHTML = '<p class="text-muted small">Unable to load feedback.</p>';
                        });
                }
            })
            .catch(() => {
                document.getElementById('feedback-stats').innerHTML = '<p class="text-muted small">Unable to load feedback statistics.</p>';
                document.getElementById('feedback-list').innerHTML = '<p class="text-muted small">Unable to load feedback.</p>';
            });
    }

    function loadPolls() {
        const candidateId = {{ $official->id }};
        const candidateType = 'brgyofficial';

        fetch(`/api/feedback/${candidateType}/${candidateId}/stats`)
            .then(response => response.json())
            .then(data => {
                displayPolls(data.polls || []);
            })
            .catch(error => {
                console.error('Error loading polls:', error);
                document.getElementById('poll-section').innerHTML = '<p class="text-muted small">Unable to load polls.</p>';
            });
    }

    function displayPolls(polls) {
        const pollSection = document.getElementById('poll-section');

        if (polls.length === 0) {
            pollSection.innerHTML = '<p class="text-muted small">No polls available.</p>';
            return;
        }

        let pollsHtml = '';
        polls.forEach(poll => {
            pollsHtml += `
                <div class="mb-4">
                    <h6 class="fw-bold">${poll.question}</h6>
                    ${poll.options.map(option => `
                        <div class="d-flex align-items-center mb-2">
                            <button class="btn btn-outline-primary btn-sm me-3 vote-btn" data-option-id="${option.id}">
                                Vote
                            </button>
                            <span class="flex-grow-1">${option.option_text}</span>
                            <span class="badge bg-secondary">${option.votes} votes</span>
                        </div>
                    `).join('')}
                </div>
            `;
        });

        pollSection.innerHTML = pollsHtml;

        // Add event listeners to vote buttons
        document.querySelectorAll('.vote-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const optionId = this.getAttribute('data-option-id');
                voteOnPoll(optionId);
            });
        });
    }

    function voteOnPoll(optionId) {
        const candidateId = {{ $official->id }};
        const candidateType = 'App\\Models\\Official';

        fetch('{{ route('poll.vote') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            credentials: 'same-origin', // ✅ include session cookies
            body: JSON.stringify({
                poll_option_id: optionId,
                feedbackable_type: candidateType,
                feedbackable_id: candidateId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Vote submitted successfully!');
                loadPolls(); // Reload polls to update vote counts
            } else {
                alert(data.error || 'Error submitting vote');
            }
        })
        .catch(error => {
            console.error('Error voting:', error);
            alert('Error submitting vote');
        });
    }

    function displayFeedbackStats(stats) {
        const statsContainer = document.getElementById('feedback-stats');
        if (stats.total_feedbacks === 0) {
            @if(!auth('web')->check() && !auth('admin')->check())
                statsContainer.innerHTML = '<p class="text-muted small">Please <a href="' + loginRoute + '" class="feedback-link">login</a> or <a href="' + registerRoute + '" class="feedback-link">register</a> to give feedback.</p>';
            @else
                statsContainer.innerHTML = '<p class="text-muted small">No feedback yet.</p>';
            @endif
            return;
        }

        let starsHtml = '';
        for (let i = 1; i <= 5; i++) {
            starsHtml += i <= Math.round(stats.average_rating)
                ? '<i class="fas fa-star text-warning"></i>'
                : '<i class="far fa-star text-muted"></i>';
        }

        statsContainer.innerHTML = `
            <div class="row text-center mb-3">
                <div class="col-md-4">
                    <h5 class="text-primary mb-1">${stats.total_feedbacks}</h5>
                    <small class="text-muted">Total Feedback</small>
                </div>
                <div class="col-md-4">
                    <h5 class="text-primary mb-1">${stats.average_rating}</h5>
                    <small class="text-muted">Average Rating</small>
                </div>
                <div class="col-md-4">
                    <h5 class="text-primary mb-1">${stats.poll_votes || 0}</h5>
                    <small class="text-muted">Poll Votes</small>
                </div>
            </div>
            <div class="row text-center mb-3">
                <div class="col-md-12">
                    <div class="mb-1">${starsHtml}</div>
                    <small class="text-muted">Overall Rating</small>
                </div>
            </div>
            <div class="rating-distribution">
                ${Object.entries(stats.rating_distribution).reverse().map(([rating, count]) => `
                    <div class="d-flex align-items-center mb-1">
                        <span class="me-2" style="min-width: 20px;">${rating}★</span>
                        <div class="progress flex-grow-1" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: ${stats.total_feedbacks > 0 ? (count / stats.total_feedbacks * 100) : 0}%"></div>
                        </div>
                        <span class="ms-2 small text-muted" style="min-width: 20px;">${count}</span>
                    </div>
                `).join('')}
            </div>
        `;
    }

    function displayFeedbackList(feedbacks) {
        const listContainer = document.getElementById('feedback-list');
        if (feedbacks.length === 0) {
            @if(!auth('web')->check() && !auth('admin')->check())
                listContainer.innerHTML = '<p class="text-muted small">Please <a href="' + loginRoute + '" class="feedback-link">login</a> or <a href="' + registerRoute + '" class="feedback-link">register</a> to give feedback.</p>';
            @else
                listContainer.innerHTML = '<p class="text-muted small">No feedback available.</p>';
            @endif
            return;
        }

        const feedbackHtml = feedbacks.map(feedback => {
            let starsHtml = '';
            if (feedback.rating) {
                for (let i = 1; i <= 5; i++) {
                    starsHtml += i <= feedback.rating
                        ? '<i class="fas fa-star text-warning"></i>'
                        : '<i class="far fa-star text-muted"></i>';
                }
            }

            return `
                <div class="border p-3 mb-3 bg-light rounded">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="flex-grow-1">
                            ${feedback.subject ? `<h6 class="text-primary mb-2">${feedback.subject}</h6>` : ''}
                            <p class="mb-2">${feedback.message}</p>
                            ${feedback.rating ? `<div class="mb-1">${starsHtml} <span class="text-muted small">(${feedback.rating}/5)</span></div>` : ''}
                        </div>
                        <small class="text-muted">${new Date(feedback.created_at).toLocaleDateString()}</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 25px; height: 25px; font-size: 10px;">
                            ${feedback.user ? feedback.user.name.charAt(0).toUpperCase() : 'A'}
                        </div>
                        <small class="text-muted ms-2">
                            ${feedback.user ? feedback.user.name : 'Anonymous'}
                        </small>
                    </div>
                </div>
            `;
        }).join('');

        listContainer.innerHTML = feedbackHtml;
    }
});
</script>
@endpush
