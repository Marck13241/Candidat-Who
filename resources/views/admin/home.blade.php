@extends('layouts.admin')
@section('title', 'Admin Dashboard')

@push('styles')
<style>
    /* Consistent accent color for icons and badges */
    .accent-icon {
        color: white !important;
    }

    .badge-hover-accent {
        background-color: var(--accent-color) !important;
        color: '#333';
        font-size: 0.75rem;
        font-weight: 600;
        padding: 2px 6px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px;
    }

    .color-accent {
        color: #14b8a6 !important;
    }

    /* Notifications dropdown */
    #notifications-container {
        max-height: 300px;
        overflow-y: auto;
        right: 0;
        left: auto;
    }

    /* Action buttons hover effect */
    .btn-outline-primary:hover {
        background-color: #14b8a6;
        border-color: #14b8a6;
        color: white;
    }
</style>
@endpush

@section('content')
    @php
        $stats = [
            ['icon'=>'users','label'=>'Total Officials','value'=>\App\Models\Official::count() + \App\Models\RunningOfficial::count() + \App\Models\CurrentSk::count() + \App\Models\RunningSk::count()],
            ['icon'=>'comments','label'=>'Feedback','value'=>\App\Models\Feedback::whereNotNull('feedbackable_type')->whereNotNull('feedbackable_id')->count()],
            ['icon'=>'user-check','label'=>'Pending Users','value'=>\App\Models\User::where('verification_status', 'pending')->count()],
        ];
        
        if(auth('admin')->user()->isSuperAdmin()) {
            $stats[] = ['icon'=>'shield-alt','label'=>'Pending Admins','value'=>\App\Models\Admin::where('verification_status', 'pending')->count()];
        }
    @endphp

    <!-- Header with Stats -->
    <div class="card shadow-sm mb-2">
        <div class="card-body p-2 d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0" style="color: var(--accent-color);">
                    Welcome, {{ auth('admin')->user()->name ?? 'Admin' }}!
                </h6>
                <small class="text-muted">{{ now()->format('M j, Y') }}</small>
            </div>
            <div class="d-flex align-items-center">

                <!-- Action Buttons -->
                <div class="btn-group btn-group-sm d-flex flex-wrap gap-1">
                    <a href="{{ route('admin.verifications.users') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-user-check accent-icon"></i> Verify Users
                        @if(\App\Models\User::where('verification_status', 'pending')->count() > 0)
                            <span class="badge badge-accent ms-1">
                                {{ \App\Models\User::where('verification_status', 'pending')->count() }}
                            </span>
                        @endif
                    </a>
                    @if(auth('admin')->user()->isSuperAdmin())
                        <a href="{{ route('admin.verifications.admins') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-shield-alt accent-icon"></i> Verify Admins
                            @if(\App\Models\Admin::where('verification_status', 'pending')->count() > 0)
                                <span class="badge badge-accent ms-1">
                                    {{ \App\Models\Admin::where('verification_status', 'pending')->count() }}
                                </span>
                            @endif
                        </a>
                    @endif
                    <a href="{{ route('admin.runningofficials.create') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-user-plus accent-icon"></i> Add Official
                    </a>
                    <a href="{{ route('admin.runningsk.create') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-user-friends accent-icon"></i> Add Running SK
                    </a>
                </div>
            </div>
        </div>

        <!-- Inline Stats -->
        <div class="row g-1 justify-content-center mt-2">
            @foreach($stats as $stat)
                <div class="col-6 col-lg-3">
                    <div class="bg-light rounded p-2 text-center border color-accent">
                        <i class="fas fa-{{ $stat['icon'] }} accent-icon mb-1" style="color: #14b8a6"></i>
                        <div class="small text-muted" style="color: #14b8a6 !important">{{ $stat['label'] }}</div>
                        <div class="fw-bold text-dark" style="color: #14b8a6 !important">{{ $stat['value'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row g-2">
        <!-- Officials Management -->
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header py-2 px-3 bg-light border-bottom">
                    <h6 class="mb-0 text-dark">
                        <i class="fas fa-users me-2 accent-icon" style="color: #14b8a6"></i>Officials Management
                    </h6>
                </div>
                <div class="card-body p-2">
                    <div class="row g-1">
                        <div class="col-6 col-md-3">
                            <a href="{{ route('admin.brgyofficials.index') }}" class="btn btn-outline-primary w-100 d-flex flex-column align-items-center py-2 text-decoration-none">
                                <i class="fas fa-building mb-1 accent-icon"></i>
                                <small class="text-dark">Barangay Officials</small>
                                <span class="badge-hover-accent mt-1">{{ \App\Models\Official::count() }}</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('admin.runningofficials.index') }}" class="btn btn-outline-primary w-100 d-flex flex-column align-items-center py-2 text-decoration-none">
                                <i class="fas fa-running mb-1 accent-icon"></i>
                                <small class="text-dark">Running Officials</small>
                                <span class="badge-hover-accent mt-1">{{ \App\Models\RunningOfficial::count() }}</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('admin.currentsk.index') }}" class="btn btn-outline-primary w-100 d-flex flex-column align-items-center py-2 text-decoration-none">
                                <i class="fas fa-users mb-1 accent-icon"></i>
                                <small class="text-dark">Current SK</small>
                                <span class="badge-hover-accent mt-1">{{ \App\Models\CurrentSk::count() }}</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('admin.runningsk.index') }}" class="btn btn-outline-primary w-100 d-flex flex-column align-items-center py-2 text-decoration-none">
                                <i class="fas fa-user-friends mb-1 accent-icon"></i>
                                <small class="text-dark">Running SK</small>
                                <span class="badge-hover-accent mt-1">{{ \App\Models\RunningSk::count() }}</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-primary w-100 d-flex flex-column align-items-center py-2 text-decoration-none">
                                <i class="fas fa-project-diagram mb-1 accent-icon"></i>
                                <small class="text-dark">Projects</small>
                                <span class="badge-hover-accent mt-1">{{ \App\Models\Project::count() }}</span>
                            </a>
                        </div>
                    </div>


                </div>
            </div>
        </div>

        <!-- Reports -->
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header py-2 px-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 text-dark">
                        <i class="fas fa-file-alt me-2 accent-icon" style="color: #14b8a6"></i>Reports
                    </h6>
                    <a href="{{ route('admin.audit-trail.index') }}" class="btn btn-sm btn-outline-success">View All</a>
                </div>
                <div class="card-body p-2">
                    @if(\App\Models\ActivityLog::count() > 0)
                        @foreach(\App\Models\ActivityLog::with('admin')->latest()->take(3)->get() as $log)
                            <div class="d-flex mb-2 p-2 bg-light rounded border">
                                <div class="flex-shrink-0 me-2">
                                    <div class="badge-accent rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                        <i class="fas fa-clock text-cyan small" style="color: #14b8a6"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="small fw-semibold mb-1 text-dark">{{ $log->action }}</div>
                                    <div class="small text-muted">
                                        {{ $log->created_at->diffForHumans() }}
                                        @if($log->admin)
                                            <span class="ms-1">by {{ $log->admin->name }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-file-alt fa-2x mb-2 accent-icon opacity-50"></i>
                            <div class="small">No reports yet</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-2 mt-2">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header py-2 px-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 text-dark">
                        <i class="fas fa-comments me-2 accent-icon" style="color: #14b8a6 !important"></i>Recent Feedback
                    </h6>
                    <a href="{{ route('admin.feedback.index') }}" class="btn btn-sm btn-outline-success">View All</a>
                </div>
                <div class="card-body p-2">
                    @if(\App\Models\Feedback::whereNotNull('feedbackable_type')->whereNotNull('feedbackable_id')->count() > 0)
                        @foreach(\App\Models\Feedback::whereNotNull('feedbackable_type')->whereNotNull('feedbackable_id')->latest()->take(4)->get() as $feedback)
                            <div class="d-flex mb-2 p-2 bg-light rounded border">
                                <div class="flex-shrink-0 me-2">
                                    <div class="badge-accent rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                        <i class="fas fa-comment text-cyan small" style="color: #14b8a6"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="small fw-semibold mb-1 text-dark">{{ Str::limit($feedback->message, 45) }}</div>
                                    <div class="small text-muted">
                                        {{ $feedback->created_at->diffForHumans() }}
                                        @if($feedback->rating)
                                            <span class="ms-2">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= $feedback->rating ? 'text-warning accent-icon' : 'text-muted' }}" style="font-size: 10px;"></i>
                                                @endfor
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-comments fa-2x mb-2 accent-icon opacity-50"></i>
                            <div class="small">No feedback yet</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header py-2 px-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 text-dark">
                        <i class="fas fa-poll me-2 accent-icon" style="color: #14b8a6"></i>Polls Overview
                    </h6>
                    <a href="{{ route('admin.polls.index') }}" class="btn btn-sm btn-outline-success">Manage Polls</a>
                </div>
                <div class="card-body p-2">
                    @php
                        $polls = \App\Models\Poll::with('options')->latest()->take(3)->get();
                    @endphp
                    @if($polls->count() > 0)
                        <div class="row g-2">
                            @foreach($polls as $poll)
                                <div class="col-md-6">
                                    <div class="border rounded p-2 bg-light">
                                        <h6 class="mb-2 text-dark">{{ Str::limit($poll->question, 50) }}</h6>
                                        @php
                                            $totalVotes = $poll->options->sum('votes');
                                        @endphp
                                        @foreach($poll->options as $option)
                                            <div class="mb-2">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <small class="text-dark">{{ Str::limit($option->option_text, 30) }}</small>
                                                    <span class="badge bg-primary">{{ $option->votes }}</span>
                                                </div>
                                                <div class="progress" style="height: 6px;">
                                                    <div class="progress-bar" role="progressbar" style="width: {{ $totalVotes > 0 ? ($option->votes / $totalVotes) * 100 : 0 }}%; background-color: #14b8a6;" aria-valuenow="{{ $option->votes }}" aria-valuemin="0" aria-valuemax="{{ $totalVotes }}"></div>
                                                </div>
                                                <small class="text-muted">{{ $totalVotes > 0 ? round(($option->votes / $totalVotes) * 100, 1) : 0 }}%</small>
                                            </div>
                                        @endforeach
                                        <div class="text-center mt-2">
                                            <small class="text-muted">Total Votes: {{ $totalVotes }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-poll fa-2x mb-2 accent-icon opacity-50"></i>
                            <div class="small">No polls available</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('notifications-toggle');
    const container = document.getElementById('notifications-container');
    const unreadCountEl = document.getElementById('notifications-unread-count');

    // Fetch recent notifications
    function loadNotifications() {
        fetch('/api/notifications/recent', {
            method: 'GET',
            credentials: 'same-origin', // send Laravel session
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            container.innerHTML = '';
            if (data.length === 0) {
                container.innerHTML = '<div class="text-center text-muted small">No notifications</div>';
                unreadCountEl.textContent = 0;
                return;
            }

            data.forEach(n => {
                const item = document.createElement('a');
                item.href = '#';
                item.classList.add('dropdown-item', 'small');
                item.textContent = n.message;
                if (!n.read_at) item.classList.add('fw-bold');
                item.addEventListener('click', () => markAsRead(n.id, item));
                container.appendChild(item);
            });

            // Update unread count
            const unreadCount = data.filter(n => !n.read_at).length;
            unreadCountEl.textContent = unreadCount;
        })
        .catch(err => console.error(err));
    }

    function markAsRead(id, el) {
        fetch(`/api/notifications/${id}/read`, {
            method: 'PATCH',
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json' }
        }).then(() => {
            el.classList.remove('fw-bold');
            unreadCountEl.textContent = parseInt(unreadCountEl.textContent) - 1;
        }).catch(err => console.error(err));
    }

    // Initial load
    loadNotifications();

    // Optional: refresh every 30s
    setInterval(loadNotifications, 30000);
});
</script>
@endpush
@endsection
