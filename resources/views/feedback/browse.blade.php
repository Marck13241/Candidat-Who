@php
    $isAdmin = str_starts_with(request()->route()->getName(), 'admin.') ||
                auth('admin')->check() ||
                str_contains(request()->path(), 'admin');
    $isUser = auth('web')->check() && !$isAdmin;
    $layout = $isAdmin ? 'layouts.admin' : ($isUser ? 'layouts.user' : 'layouts.guest');
@endphp

@extends($layout)

@section('title', 'Browse Feedback')

@section('content')
<div class="container">
    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color:#14b8a6;">Community Feedback</h1>
        <p class="text-muted">Browse verified feedback from the community about our candidates and officials.</p>
    </div>

    <!-- Search and Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="GET" action="{{ route('feedback.browse') }}" class="row g-3">
                        <!-- Search Input -->
                        <div class="col-md-6">
                            <label for="search" class="form-label">Search Feedback</label>
                            <input type="text" class="form-control" id="search" name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Search by message, subject, or name...">
                        </div>

                        <!-- Type Filter -->
                        <div class="col-md-2">
                            <label for="type" class="form-label">Official Type</label>
                            <select class="form-select" id="type" name="type">
                                <option value="">All Types</option>
                                <option value="runningofficial" {{ request('type') == 'runningofficial' ? 'selected' : '' }}>Running Officials</option>
                                <option value="runningsk" {{ request('type') == 'runningsk' ? 'selected' : '' }}>Running SK</option>
                                <option value="brgyofficial" {{ request('type') == 'brgyofficial' ? 'selected' : '' }}>Barangay Officials</option>
                                <option value="currentsk" {{ request('type') == 'currentsk' ? 'selected' : '' }}>Current SK</option>
                            </select>
                        </div>

                        <!-- Rating Filter -->
                        <div class="col-md-2">
                            <label for="rating" class="form-label">Rating</label>
                            <select class="form-select" id="rating" name="rating">
                                <option value="">All Ratings</option>
                                <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>★★★★★ (5)</option>
                                <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>★★★★☆ (4)</option>
                                <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>★★★☆☆ (3)</option>
                                <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>★★☆☆☆ (2)</option>
                                <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>★☆☆☆☆ (1)</option>
                            </select>
                        </div>

                        <!-- Sort Options -->
                        <div class="col-md-2">
                            <label for="sort" class="form-label">Sort By</label>
                            <select class="form-select" id="sort" name="sort">
                                <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Latest First</option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                                <option value="rating_high" {{ request('sort') == 'rating_high' ? 'selected' : '' }}>Highest Rating</option>
                                <option value="rating_low" {{ request('sort') == 'rating_low' ? 'selected' : '' }}>Lowest Rating</option>
                            </select>
                        </div>

                        <!-- Buttons -->
                        <div class="col-12">
                            <button type="submit" class="btn me-2" style="background-color:#14b8a6; color:#fff; border:none;">
                                <i class="fas fa-search me-1"></i>Search
                            </button>
                            <a href="{{ route('feedback.browse') }}" class="btn btn-outline-secondary">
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
            Showing {{ $feedbacks->count() }} of {{ $feedbacks->total() }} feedback entries
            @if(request('search'))
                for "{{ request('search') }}"
            @endif
        </p>
    </div>

    <!-- Feedback Cards -->
    @if($feedbacks->count() > 0)
        <div class="row">
            @foreach($feedbacks as $feedback)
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
                                <h6 class="mb-2" style="color:#14b8a6;">{{ $feedback->subject }}</h6>
                            @endif

                            <!-- Message -->
                            <p class="card-text mb-3">
                                {{ Str::limit($feedback->message, 150) }}
                            </p>

                            <!-- User Info -->
                            @if($feedback->user)
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                         style="width: 30px; height: 30px; font-size: 12px; background-color:#14b8a6; color:#fff;">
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
            {{ $feedbacks->appends(request()->query())->links() }}
        </div>
    @else
        <!-- No Results -->
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-comments text-muted" style="font-size: 4rem;"></i>
            </div>
            <h4 class="text-muted mb-3">No Feedback Found</h4>
            <p class="text-muted mb-4">
                @if(request()->hasAny(['search', 'type', 'rating']))
                    No feedback matches your current filters. Try adjusting your search criteria.
                @else
                    No verified feedback has been submitted yet.
                @endif
            </p>
            @if(request()->hasAny(['search', 'type', 'rating']))
                <a href="{{ route('feedback.browse') }}" class="btn" style="background-color:#14b8a6; color:#fff; border:none;">
                    <i class="fas fa-times me-1"></i>Clear Filters
                </a>
            @endif
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit form on filter change for better UX
    document.querySelectorAll('#type, #rating, #sort').forEach(select => {
        select.addEventListener('change', function() {
            this.closest('form').submit();
        });
    });
});
</script>
@endpush
