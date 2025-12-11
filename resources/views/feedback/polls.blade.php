@php
    $layout = auth()->check() ? 'layouts.user' : 'layouts.guest';
@endphp

@extends($layout)

@section('title', 'Polls')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color: #14b8a6;">Polls</h1>
        <p class="text-muted">Vote on polls for candidates and officials.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($polls->count() > 0)
        @foreach($polls as $official => $officialPolls)
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header" style="background-color: #14b8a6; color: white;">
                    <h5 class="mb-0">{{ $official }}</h5>
                </div>
                <div class="card-body">
                    @foreach($officialPolls as $poll)
                        <div class="poll-item mb-4 p-3 border rounded">
                            <h6 class="fw-bold mb-3">{{ $poll->question }}</h6>

                            @php
                                $hasVoted = false;
                                if (auth()->check()) {
                                    $hasVoted = \App\Models\Feedback::where('user_id', auth()->id())
                                        ->whereHas('pollOption', fn($q) => $q->where('poll_id', $poll->id))
                                        ->exists();
                                } else {
                                    $votedPolls = session()->get('voted_polls', []);
                                    $hasVoted = in_array($poll->id, $votedPolls);
                                }
                            @endphp

                            @if($hasVoted)
                                <div class="alert alert-info">
                                    <i class="fas fa-check-circle me-2"></i>You have already voted on this poll.
                                </div>
                            @endif

                            <form action="{{ route('poll.vote') }}" method="POST" class="poll-form" data-poll-id="{{ $poll->id }}">
                                @csrf
                                <input type="hidden" name="feedbackable_type" value="{{ $poll->feedbackable_type }}">
                                <input type="hidden" name="feedbackable_id" value="{{ $poll->feedbackable_id }}">

                                @foreach($poll->options as $option)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="poll_option_id"
                                               id="poll_{{ $poll->id }}_option_{{ $option->id }}"
                                               value="{{ $option->id }}"
                                               {{ $hasVoted ? 'disabled' : '' }}>
                                        <label class="form-check-label" for="poll_{{ $poll->id }}_option_{{ $option->id }}">
                                            {{ $option->option_text }}
                                            <span class="badge bg-secondary ms-2">{{ $option->votes }} votes</span>
                                        </label>
                                    </div>
                                @endforeach

                                @if(!$hasVoted)
                                    <button type="submit" class="btn btn-sm mt-2" style="background-color: #14b8a6; color: white; border: none;">
                                        <i class="fas fa-vote-yea me-1"></i>Vote
                                    </button>
                                @endif
                            </form>

                            <div class="mt-3">
                                <small class="text-muted">Total votes: {{ $poll->options->sum('votes') }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    @else
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-poll text-muted" style="font-size: 4rem;"></i>
            </div>
            <h4 class="text-muted mb-3">No Polls Available</h4>
            <p class="text-muted">There are currently no polls to vote on.</p>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.poll-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Voting...';

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Disable all radio buttons in this poll
                    this.querySelectorAll('input[type="radio"]').forEach(radio => {
                        radio.disabled = true;
                    });

                    // Hide submit button
                    submitBtn.style.display = 'none';

                    // Show success message
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-success mt-2';
                    alertDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i>Vote submitted successfully!';
                    this.appendChild(alertDiv);

                    // Update vote counts
                    location.reload();
                } else {
                    alert(data.error || 'An error occurred while voting.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while voting.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    });
});
</script>
@endsection
