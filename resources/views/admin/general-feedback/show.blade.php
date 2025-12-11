@extends('layouts.admin')

@section('title', 'View General Feedback')

@section('content')
<div class="container">
    <div class="text-center mb-4">
        <h2 class="fw-bold" style="color: #14b8a6;">Feedback Details</h2>
        <p class="text-muted">Complete view of this general feedback</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="mb-3"><strong>ID:</strong> {{ $feedback->id }}</div>
            <div class="mb-3"><strong>Name:</strong> {{ $feedback->user->name ?? 'Anonymous' }}</div>
            <div class="mb-3"><strong>Email:</strong> {{ $feedback->contact_email ?? $feedback->user->email ?? 'N/A' }}</div>
            <div class="mb-3"><strong>Subject:</strong> {{ $feedback->subject ?? 'N/A' }}</div>
            <div class="mb-3">
                <strong>Message:</strong>
                <div class="p-3 border rounded bg-light text-start" style="white-space: pre-wrap; text-align: left;">
                    {{ $feedback->message ?? 'No message provided.' }}
                </div>
            </div>
            <div class="mb-3">
                <strong>Rating:</strong>
                @if($feedback->rating)
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $feedback->rating)
                            <i class="fas fa-star text-warning"></i>
                        @else
                            <i class="far fa-star text-muted"></i>
                        @endif
                    @endfor
                    ({{ $feedback->rating }}/5)
                @else
                    N/A
                @endif
            </div>
            <div class="mb-3"><strong>Date:</strong> {{ $feedback->created_at->format('M d, Y') }}</div>

            <a href="{{ route('admin.general-feedback.index') }}" 
               class="btn mt-3" 
               style="background-color: #14b8a6; color: white;">
                <i class="fas fa-arrow-left"></i> Back to General Feedback List
            </a>
        </div>
    </div>
</div>
@endsection
