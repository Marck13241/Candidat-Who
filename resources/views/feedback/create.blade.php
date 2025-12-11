@php
    $layout = auth()->check() ? 'layouts.user' : 'layouts.guest';
@endphp

@extends($layout)

@section('title', 'Feedback & Poll')

@section('content')
<div class="container mt-5">
    <h2>{{ isset($existingFeedback) ? 'Edit Your Feedback' : 'Submit Your Feedback' }}</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(isset($existingFeedback))
        <div class="alert alert-info">
            You have already submitted feedback. You can edit it below.
        </div>
    @endif

    <form action="{{ route('feedback.store') }}" method="POST">
        @csrf

        <!-- Hidden inputs for feedbackable -->
        @if(request('feedbackable_type'))
            <input type="hidden" name="feedbackable_type" value="{{ request('feedbackable_type') }}">
        @endif
        @if(request('feedbackable_id'))
            <input type="hidden" name="feedbackable_id" value="{{ request('feedbackable_id') }}">
        @endif

        <!-- Email for guests -->
        @if(!auth()->check())
        <div class="mb-3">
            <label for="contact_email" class="form-label">Email</label>
            <input type="email" class="form-control" id="contact_email" name="contact_email" value="{{ old('contact_email', isset($existingFeedback) ? $existingFeedback->contact_email : '') }}" required>
        </div>
        @endif

        <!-- Subject -->
        <div class="mb-3">
            <label for="subject" class="form-label">Subject (optional)</label>
            <input type="text" class="form-control" id="subject" name="subject" value="{{ old('subject', isset($existingFeedback) ? $existingFeedback->subject : '') }}">
        </div>

        <!-- Message -->
        <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" name="message" rows="4" required>{{ old('message', isset($existingFeedback) ? $existingFeedback->message : '') }}</textarea>
        </div>

        <!-- Rating -->
        <div class="mb-3">
            <label class="form-label">Rating (optional)</label>
            <select class="form-select" name="rating">
                <option value="">Select rating</option>
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" {{ old('rating', isset($existingFeedback) ? $existingFeedback->rating : '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
        </div>

        <!-- Poll -->
        @if($polls->count())
        <div class="mb-3">
            <label class="form-label">Poll (optional)</label>
            @foreach($polls as $poll)
                <p class="fw-bold">{{ $poll->question }}</p>
                @foreach($poll->options as $option)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="poll_option_id" id="option{{ $option->id }}" value="{{ $option->id }}" {{ old('poll_option_id', isset($existingFeedback) ? $existingFeedback->poll_option_id : '') == $option->id ? 'checked' : '' }}>
                        <label class="form-check-label" for="option{{ $option->id }}">{{ $option->option_text }}</label>
                    </div>
                @endforeach
            @endforeach
        </div>
        @endif

        <button type="submit" class="btn" style="background-color:#14b8a6; color:#fff; border:none;">
            {{ isset($existingFeedback) ? 'Update Feedback' : 'Submit Feedback' }}
        </button>
    </form>
</div>
@endsection
