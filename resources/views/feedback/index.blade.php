@php
    $isAdmin = str_starts_with(request()->route()->getName(), 'admin.') ||
                auth('admin')->check() ||
                str_contains(request()->path(), 'admin');
    $isUser = auth('web')->check() && !$isAdmin;
    $layout = $isAdmin ? 'layouts.admin' : ($isUser ? 'layouts.user' : 'layouts.guest');
@endphp

@extends($layout)

@section('title', 'Feedback')

@section('content')
<div class="container">
    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color: #14b8a6;">Feedback</h1>
        <p class="text-muted">Browse general feedback and feedback about candidates and officials.</p>
    </div>

    <!-- Bootstrap Tabs -->
    <ul class="nav nav-tabs" id="feedbackTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general"
                type="button" role="tab" aria-controls="general" aria-selected="true"
                style="color: #14b8a6;">General Feedback</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="candidate-tab" data-bs-toggle="tab" data-bs-target="#candidate"
                type="button" role="tab" aria-controls="candidate" aria-selected="false"
                style="color: #14b8a6;">Candidate Feedback</button>
        </li>
    </ul>

    <div class="tab-content" id="feedbackTabsContent">
        <!-- General Feedback Tab -->
        <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
            <div class="mt-4">
                <!-- Search and Filters -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <form method="GET" action="{{ route('feedback.index') }}" class="row g-3">
                                    <input type="hidden" name="tab" value="general">
                                    <!-- Search Input -->
                                    <div class="col-md-6">
                                        <label for="search_general" class="form-label">Search Feedback</label>
                                        <input type="text" class="form-control" id="search_general" name="search"
                                               value="{{ request('tab') == 'general' ? request('search') : '' }}"
                                               placeholder="Search by message, subject, or name...">
                                    </div>

                                    <!-- Rating Filter -->
                                    <div class="col-md-3">
                                        <label for="rating_general" class="form-label">Rating</label>
                                        <select class="form-select" id="rating_general" name="rating">
                                            <option value="">All Ratings</option>
                                            <option value="5" {{ (request('tab') == 'general' && request('rating') == '5') ? 'selected' : '' }}>★★★★★ (5)</option>
                                            <option value="4" {{ (request('tab') == 'general' && request('rating') == '4') ? 'selected' : '' }}>★★★★☆ (4)</option>
                                            <option value="3" {{ (request('tab') == 'general' && request('rating') == '3') ? 'selected' : '' }}>★★★☆☆ (3)</option>
                                            <option value="2" {{ (request('tab') == 'general' && request('rating') == '2') ? 'selected' : '' }}>★★☆☆☆ (2)</option>
                                            <option value="1" {{ (request('tab') == 'general' && request('rating') == '1') ? 'selected' : '' }}>★☆☆☆☆ (1)</option>
                                        </select>
                                    </div>

                                    <!-- Sort Options -->
                                    <div class="col-md-3">
                                        <label for="sort_general" class="form-label">Sort By</label>
                                        <select class="form-select" id="sort_general" name="sort">
                                            <option value="latest" {{ (request('tab') == 'general' && request('sort', 'latest') == 'latest') ? 'selected' : '' }}>Latest First</option>
                                            <option value="oldest" {{ (request('tab') == 'general' && request('sort') == 'oldest') ? 'selected' : '' }}>Oldest First</option>
                                            <option value="rating_high" {{ (request('tab') == 'general' && request('sort') == 'rating_high') ? 'selected' : '' }}>Highest Rating</option>
                                            <option value="rating_low" {{ (request('tab') == 'general' && request('sort') == 'rating_low') ? 'selected' : '' }}>Lowest Rating</option>
                                        </select>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="col-12">
                                        <button type="submit" class="btn text-white me-2" style="background-color: #14b8a6; border-color: #14b8a6;">
                                            <i class="fas fa-search me-1"></i>Search
                                        </button>
                                        <a href="{{ route('feedback.index', ['tab' => 'general']) }}" class="btn"
                                           style="color: #14b8a6; border: 1px solid #14b8a6;">
                                            <i class="fas fa-times me-1"></i>Clear Filters
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Results Count -->
                <div class="mb-4">
                    <p class="text-muted">
                        Showing {{ $generalFeedbacks->count() }} of {{ $generalFeedbacks->total() }} general feedback entries
                        @if(request('tab') == 'general' && request('search'))
                            for "{{ request('search') }}"
                        @endif
                    </p>
                </div>

                <!-- Feedback Cards -->
                @if($generalFeedbacks->count() > 0)
                    <div class="row">
                        @foreach($generalFeedbacks as $feedback)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <!-- Header -->
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <h6 class="card-title mb-1">
                                                    <strong>General Feedback</strong>
                                                </h6>
                                            </div>
                                            <small class="text-muted">
                                                {{ $feedback->created_at->format('M d, Y') }}
                                            </small>
                                        </div>

                                        <!-- Rating -->
                                        @if($feedback->rating)
                                            <div class="mb-2">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $feedback->rating)
                                                        <i class="fas fa-star text-warning"></i>
                                                    @else
                                                        <i class="far fa-star text-muted"></i>
                                                    @endif
                                                @endfor
                                                <span class="ms-1 text-muted small">({{ $feedback->rating }}/5)</span>
                                            </div>
                                        @endif

                                        <!-- Subject -->
                                        @if($feedback->subject)
                                            <h6 class="mb-2" style="color: #14b8a6;">{{ $feedback->subject }}</h6>
                                        @endif

                                        <!-- Message -->
                                        <p class="card-text mb-3">
                                            {{ Str::limit($feedback->message, 150) }}
                                        </p>

                                        <!-- User Info -->
                                        @if($feedback->user)
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle text-white d-flex align-items-center justify-content-center"
                                                     style="width: 30px; height: 30px; font-size: 12px; background-color: #14b8a6;">
                                                    {{ strtoupper(substr($feedback->user->name ?? 'A', 0, 1)) }}
                                                </div>
                                                <small class="text-muted ms-2">
                                                    {{ $feedback->user->name ?? 'Anonymous' }}
                                                </small>
                                            </div>
                                        @else
                                            <small class="text-muted">
                                                <i class="fas fa-user-secret me-1"></i>Anonymous
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $generalFeedbacks->appends(request()->query())->links() }}
                    </div>
                @else
                    <!-- No Results -->
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-comments text-muted" style="font-size: 4rem;"></i>
                        </div>
                        <h4 class="text-muted mb-3">No General Feedback Found</h4>
                        <p class="text-muted mb-4">
                            @if(request('tab') == 'general' && request()->hasAny(['search', 'rating']))
                                No general feedback matches your current filters. Try adjusting your search criteria.
                            @else
                                No verified general feedback has been submitted yet.
                            @endif
                        </p>
                        @if(request('tab') == 'general' && request()->hasAny(['search', 'rating']))
                            <a href="{{ route('feedback.index', ['tab' => 'general']) }}" class="btn text-white"
                               style="background-color: #14b8a6; border-color: #14b8a6;">
                                <i class="fas fa-times me-1"></i>Clear Filters
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Candidate Feedback Tab -->
        <div class="tab-pane fade" id="candidate" role="tabpanel" aria-labelledby="candidate-tab">
            <div class="mt-4">
                <!-- Search and Filters -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <form method="GET" action="{{ route('feedback.index') }}" class="row g-3">
                                    <input type="hidden" name="tab" value="candidate">
                                    <!-- Search Input -->
                                    <div class="col-md-4">
                                        <label for="search_candidate" class="form-label">Search Feedback</label>
                                        <input type="text" class="form-control" id="search_candidate" name="search"
                                               value="{{ request('tab') == 'candidate' ? request('search') : '' }}"
                                               placeholder="Search by message, subject, or name...">
                                    </div>

                                    <!-- Type Filter -->
                                    <div class="col-md-2">
                                        <label for="type_candidate" class="form-label">Official Type</label>
                                        <select class="form-select" id="type_candidate" name="type">
                                            <option value="">All Types</option>
                                            <option value="runningofficial" {{ (request('tab') == 'candidate' && request('type') == 'runningofficial') ? 'selected' : '' }}>Running Officials</option>
                                            <option value="runningsk" {{ (request('tab') == 'candidate' && request('type') == 'runningsk') ? 'selected' : '' }}>Running SK</option>
                                            <option value="brgyofficial" {{ (request('tab') == 'candidate' && request('type') == 'brgyofficial') ? 'selected' : '' }}>Barangay Officials</option>
                                            <option value="currentsk" {{ (request('tab') == 'candidate' && request('type') == 'currentsk') ? 'selected' : '' }}>Current SK</option>
                                        </select>
                                    </div>

                                    <!-- Rating Filter -->
                                    <div class="col-md-2">
                                        <label for="rating_candidate" class="form-label">Rating</label>
                                        <select class="form-select" id="rating_candidate" name="rating">
                                            <option value="">All Ratings</option>
                                            <option value="5" {{ (request('tab') == 'candidate' && request('rating') == '5') ? 'selected' : '' }}>★★★★★ (5)</option>
                                            <option value="4" {{ (request('tab') == 'candidate' && request('rating') == '4') ? 'selected' : '' }}>★★★★☆ (4)</option>
                                            <option value="3" {{ (request('tab') == 'candidate' && request('rating') == '3') ? 'selected' : '' }}>★★★☆☆ (3)</option>
                                            <option value="2" {{ (request('tab') == 'candidate' && request('rating') == '2') ? 'selected' : '' }}>★★☆☆☆ (2)</option>
                                            <option value="1" {{ (request('tab') == 'candidate' && request('rating') == '1') ? 'selected' : '' }}>★☆☆☆☆ (1)</option>
                                        </select>
                                    </div>

                                    <!-- Sort Options -->
                                    <div class="col-md-2">
                                        <label for="sort_candidate" class="form-label">Sort By</label>
                                        <select class="form-select" id="sort_candidate" name="sort">
                                            <option value="latest" {{ (request('tab') == 'candidate' && request('sort', 'latest') == 'latest') ? 'selected' : '' }}>Latest First</option>
                                            <option value="oldest" {{ (request('tab') == 'candidate' && request('sort') == 'oldest') ? 'selected' : '' }}>Oldest First</option>
                                            <option value="rating_high" {{ (request('tab') == 'candidate' && request('sort') == 'rating_high') ? 'selected' : '' }}>Highest Rating</option>
                                            <option value="rating_low" {{ (request('tab') == 'candidate' && request('sort') == 'rating_low') ? 'selected' : '' }}>Lowest Rating</option>
                                        </select>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="col-12">
                                        <button type="submit" class="btn text-white me-2" style="background-color: #14b8a6; border-color: #14b8a6;">
                                            <i class="fas fa-search me-1"></i>Search
                                        </button>
                                        <a href="{{ route('feedback.index', ['tab' => 'candidate']) }}" class="btn"
                                           style="color: #14b8a6; border: 1px solid #14b8a6;">
                                            <i class="fas fa-times me-1"></i>Clear Filters
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Results Count -->
                <div class="mb-4">
                    <p class="text-muted">
                        Showing {{ $candidateFeedbacks->count() }} of {{ $candidateFeedbacks->total() }} candidate feedback entries
                        @if(request('tab') == 'candidate' && request('search'))
                            for "{{ request('search') }}"
                        @endif
                    </p>
                </div>

                <!-- Feedback Cards -->
                @if($candidateFeedbacks->count() > 0)
                    <div class="row">
                        @foreach($candidateFeedbacks as $feedback)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <!-- Header -->
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <h6 class="card-title mb-1">
                                                    <strong>{{ $feedback->feedbackable_name }}</strong>
                                                </h6>
                                                <small class="text-muted">
                                                    {{ class_basename($feedback->feedbackable_type) }}
                                                </small>
                                            </div>
                                            <small class="text-muted">
                                                {{ $feedback->created_at->format('M d, Y') }}
                                            </small>
                                        </div>

                                        <!-- Rating -->
                                        @if($feedback->rating)
                                            <div class="mb-2">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $feedback->rating)
                                                        <i class="fas fa-star text-warning"></i>
                                                    @else
                                                        <i class="far fa-star text-muted"></i>
                                                    @endif
                                                @endfor
                                                <span class="ms-1 text-muted small">({{ $feedback->rating }}/5)</span>
                                            </div>
                                        @endif

                                        <!-- Subject -->
                                        @if($feedback->subject)
                                            <h6 class="mb-2" style="color: #14b8a6;">{{ $feedback->subject }}</h6>
                                        @endif

                                        <!-- Message -->
                                        <p class="card-text mb-3">
                                            {{ Str::limit($feedback->message, 150) }}
                                        </p>

                                        <!-- User Info -->
                                        @if($feedback->user)
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle text-white d-flex align-items-center justify-content-center"
                                                     style="width: 30px; height: 30px; font-size: 12px; background-color: #14b8a6;">
                                                    {{ strtoupper(substr($feedback->user->name ?? 'A', 0, 1)) }}
                                                </div>
                                                <small class="text-muted ms-2">
                                                    {{ $feedback->user->name ?? 'Anonymous' }}
                                                </small>
                                            </div>
                                        @else
                                            <small class="text-muted">
                                                <i class="fas fa-user-secret me-1"></i>Anonymous
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $candidateFeedbacks->appends(request()->query())->links() }}
                    </div>
                @else
                    <!-- No Results -->
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-comments text-muted" style="font-size: 4rem;"></i>
                        </div>
                        <h4 class="text-muted mb-3">No Candidate Feedback Found</h4>
                        <p class="text-muted mb-4">
                            @if(request('tab') == 'candidate' && request()->hasAny(['search', 'rating', 'type']))
                                No candidate feedback matches your current filters. Try adjusting your search criteria.
                            @else
                                No verified candidate feedback has been submitted yet.
                            @endif
                        </p>
                        @if(request('tab') == 'candidate' && request()->hasAny(['search', 'rating', 'type']))
                            <a href="{{ route('feedback.index', ['tab' => 'candidate']) }}" class="btn text-white"
                               style="background-color: #14b8a6; border-color: #14b8a6;">
                                <i class="fas fa-times me-1"></i>Clear Filters
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
