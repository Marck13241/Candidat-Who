@extends('layouts.admin')

@section('title', 'General Feedback Management')

@section('content')
<div class="container">
    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color: #14b8a6;">General Feedback Management</h1>
        <p class="text-muted">View and manage contact inquiries and general user feedback</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if($feedbacks->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead style="background-color: #14b8a6; color: #fff;">
                            <tr>
                                <th>ID</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Rating</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($feedbacks as $feedback)
                                <tr>
                                    <td>{{ $feedback->id }}</td>
                                    <td>{{ $feedback->contact_email ?? $feedback->user->email ?? 'N/A' }}</td>
                                    <td>{{ $feedback->subject ?? 'N/A' }}</td>
                                    <td>
                                        <div style="max-width: 200px; max-height: 80px; overflow-y: auto; padding: 5px; border: 1px solid #dee2e6; border-radius: 4px;">
                                            {{ \Illuminate\Support\Str::limit($feedback->message, 50) }}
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
                                    <td>{{ $feedback->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.general-feedback.show', $feedback->id) }}" 
                                           class="btn btn-sm" 
                                           style="border: 1px solid #14b8a6; color: #14b8a6;">
                                            <i class="fas fa-eye"></i> View
                                        </a>

                                        <form action="{{ route('admin.general-feedback.verify', $feedback->id) }}" 
                                              method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm" 
                                                    style="border: 1px solid #14b8a6; color: #14b8a6;">
                                                <i class="fas {{ $feedback->verified ? 'fa-times' : 'fa-check' }}"></i> 
                                                {{ $feedback->verified ? 'Unverify' : 'Verify' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.general-feedback.destroy', $feedback->id) }}" 
                                              method="POST" style="display:inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this feedback?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $feedbacks->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No General Feedback Yet</h4>
                    <p class="text-muted">There are no general feedback entries to display.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
