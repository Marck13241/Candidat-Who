@extends('layouts.admin')

@section('title', 'Feedback Management')

@section('content')
<div class="container">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color: #14b8a6;">Feedback Management</h1>
        <p class="text-muted">View and manage all user feedback</p>
    </div>

    <!-- Feedback List -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if($feedbacks->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead style="background-color: #14b8a6; color: #fff;">
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Candidate</th>
                                <th>Message</th>
                                <th>Rating</th>
                                <th>Verified</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($feedbacks as $feedback)
                                <tr>
                                    <td>{{ $feedback->id }}</td>
                                    <td>
                                        @if($feedback->user)
                                            {{ $feedback->user->name ?? 'N/A' }}
                                        @else
                                            <span class="text-muted">Anonymous</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($feedback->feedbackable)
                                            {{ $feedback->feedbackable_name ?? 'N/A' }}
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td style="vertical-align: top;">
                                        <div style="max-width: 350px; max-height: 50px; height: auto; overflow-y: auto; overflow-wrap: break-word; padding: 5px; border: 1px solid #dee2e6; border-radius: 4px;">
                                            {{ $feedback->message }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($feedback->rating)
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $feedback->rating)
                                                    <i class="fas fa-star" style="color: #14b8a6;"></i>
                                                @else
                                                    <i class="far fa-star text-muted"></i>
                                                @endif
                                            @endfor
                                            ({{ $feedback->rating }}/5)
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        @if($feedback->verified)
                                            <span class="badge" style="background-color: #14b8a6;">Verified</span>
                                        @else
                                            <span class="badge bg-secondary">Unverified</span>
                                        @endif
                                    </td>
                                    <td>{{ $feedback->created_at->format('M d, Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('admin.feedback.show', $feedback->id) }}"
                                           class="btn btn-sm"
                                           style="border: 1px solid #14b8a6; color: #14b8a6;">
                                            <i class="fas fa-eye"></i> View
                                        </a>

                                        <form action="{{ route('admin.feedback.verify', $feedback->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm" style="border: 1px solid #14b8a6; color: #14b8a6;" title="Toggle Verify">
                                                @if($feedback->verified)
                                                    <i class="fas fa-check-circle"></i> Unverify
                                                @else
                                                    <i class="far fa-check-circle"></i> Verify
                                                @endif
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.feedback.destroy', $feedback->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this feedback?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Feedback">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $feedbacks->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No Feedback Yet</h4>
                    <p class="text-muted">There are no feedback entries to display.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
