@extends('layouts.admin')
@section('title', 'View Poll')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Poll Details</h4>
        <div>
            <a href="{{ route('admin.polls.edit', $poll) }}" 
               class="btn w-100 mb-2 me-2" 
               style="background-color: #14b8a6; color: white;">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.polls.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Polls
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ $poll->question }}</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6>Poll Options & Results</h6>
                        @php
                            $totalVotes = $poll->options->sum('votes');
                        @endphp
                        @foreach($poll->options as $option)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span>{{ $option->option_text }}</span>
                                    <span class="badge bg-primary">{{ $option->votes }} votes</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $totalVotes > 0 ? ($option->votes / $totalVotes) * 100 : 0 }}%" aria-valuenow="{{ $option->votes }}" aria-valuemin="0" aria-valuemax="{{ $totalVotes }}"></div>
                                </div>
                                <small class="text-muted">{{ $totalVotes > 0 ? round(($option->votes / $totalVotes) * 100, 1) : 0 }}% of total votes</small>
                            </div>
                        @endforeach
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="border rounded p-3 text-center">
                                <h4 class="text-primary">{{ $totalVotes }}</h4>
                                <small class="text-muted">Total Votes</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 text-center">
                                <h4 class="text-success">{{ $poll->options->count() }}</h4>
                                <small class="text-muted">Options</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Poll Information</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>ID:</strong> {{ $poll->id }}
                    </div>
                    <div class="mb-3">
                        <strong>Candidate:</strong> {{ $poll->feedbackable ? $poll->feedbackable->name : 'N/A' }}
                    </div>
                    <div class="mb-3">
                        <strong>Position:</strong> {{ $poll->feedbackable ? $poll->feedbackable->position : 'N/A' }}
                    </div>
                    <div class="mb-3">
                        <strong>Created:</strong> {{ $poll->created_at->format('M d, Y H:i') }}
                    </div>
                    <div class="mb-3">
                        <strong>Last Updated:</strong> {{ $poll->updated_at->format('M d, Y H:i') }}
                    </div>
                    <div class="mb-3">
                        <strong>Status:</strong>
                        <span class="badge bg-success">Active</span>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">Actions</h6>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.polls.edit', $poll) }}" 
                       class="btn w-100 mb-2" 
                       style="background-color: #14b8a6; color: white;">
                        <i class="fas fa-edit"></i> Edit Poll
                    </a>
                    <form action="{{ route('admin.polls.destroy', $poll) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this poll?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash"></i> Delete Poll
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
