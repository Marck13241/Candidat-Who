@extends('layouts.admin')
@section('title', 'Polls Management')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Polls Management</h4>
        <a href="{{ route('admin.polls.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create Poll
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            @if($polls->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th>ID</th>
                                <th>Question</th>
                                <th>Candidate</th>
                                <th>Options</th>
                                <th>Total Votes</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($polls as $poll)
                                <tr class="text-center">
                                    <td>{{ $poll->id }}</td>
                                    <td>{{ $poll->question }}</td>
                                    <td>
                                        {{ $poll->feedbackable ? $poll->feedbackable->name : 'N/A' }}
                                    </td>
                                    <td>
                                        <ul class="list-unstyled mb-0 text-start">
                                            @foreach($poll->options as $option)
                                                <li>{{ $option->option_text }} ({{ $option->votes }} votes)</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>{{ $poll->options->sum('votes') }}</td>
                                    <td>{{ $poll->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.polls.show', $poll) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <a href="{{ route('admin.polls.edit', $poll) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.polls.destroy', $poll) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this poll?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-poll fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No polls found</h5>
                    <p class="text-muted">Create your first poll to get started.</p>
                    <a href="{{ route('admin.polls.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create Poll
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
