@extends('layouts.admin')
@section('title', 'Audit Trail')

@push('styles')
<style>
    .badge-action {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    .table-responsive {
        max-height: 70vh;
        overflow-y: auto;
    }
    .filter-section {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 0.375rem;
        margin-bottom: 1rem;
    }
/* --- Centered Pagination Wrapper --- */
.d-flex.justify-content-center {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 25px;
}

/* --- Pagination Container --- */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

/* --- Page Buttons --- */
.pagination .page-item .page-link {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 8px 14px !important;
    min-width: 38px !important;
    border-radius: 8px !important;
    font-weight: 500 !important;
    font-size: 0.95rem !important;
    border: 1px solid #dee2e6 !important;
    color: #0d6efd !important;
    background: #fff !important;
    transition: all 0.2s ease-in-out !important;
}

/* --- Active Page --- */
.pagination .page-item.active .page-link {
    background-color: #0d6efd !important;
    border-color: #0d6efd !important;
    color: #fff !important;
    box-shadow: 0 0 6px rgba(13, 110, 253, 0.4) !important;
}

/* --- Disabled Page --- */
.pagination .page-item.disabled .page-link {
    background-color: #f8f9fa !important;
    color: #adb5bd !important;
    pointer-events: none !important;
    border-color: #dee2e6 !important;
}

/* --- Hover --- */
.pagination .page-item:not(.disabled) .page-link:hover {
    background-color: #e9ecef !important;
    color: #0d6efd !important;
    border-color: #adb5bd !important;
    transform: translateY(-1px);
}

/* --- Remove Chevron Arrows --- */
.pagination .page-link svg {
    display: none !important;
}

/* --- Mobile --- */
@media (max-width: 576px) {
    .pagination .page-item .page-link {
        padding: 6px 10px !important;
        font-size: 0.85rem !important;
        min-width: 32px !important;
    }
}

/* Fix positioning and spacing */
.pagination .page-link {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 4px !important;
    line-height: 1 !important;
    padding: 6px 12px !important;
    min-width: 36px !important;
    border-radius: 6px !important;
}

/* Center the entire pagination */
.pagination {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    margin-top: 1rem !important;
}
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h6 class="mb-0">
                        <i class="fas fa-history me-2 text-primary"></i>
                        Audit Trail - System Activity Logs
                    </h6>
                </div>

                <!-- Filters -->
                <div class="filter-section mx-3 mt-3">
                    <form method="GET" class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">Action</label>
                            <select name="action" class="form-select">
                                <option value="">All Actions</option>
                                @foreach($actions as $action)
                                    <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                        {{ ucfirst($action) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Admin</label>
                            <select name="admin_id" class="form-select">
                                <option value="">All Admins</option>
                                @foreach($admins as $admin)
                                    <option value="{{ $admin->id }}" {{ request('admin_id') == $admin->id ? 'selected' : '' }}>
                                        {{ $admin->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Model Type</label>
                            <select name="model_type" class="form-select">
                                <option value="">All Types</option>
                                @foreach($modelTypes as $type)
                                    <option value="{{ $type }}" {{ request('model_type') == $type ? 'selected' : '' }}>
                                        {{ class_basename($type) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="{{ route('admin.audit-trail.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </form>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Admin</th>
                                    <th>Action</th>
                                    <th>Model</th>
                                    <th>Description</th>
                                    <th>IP Address</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                    <tr>
                                        <td>
                                            <small class="text-muted">
                                                {{ $log->created_at->format('M j, Y') }}<br>
                                                {{ $log->created_at->format('g:i A') }}
                                            </small>
                                        </td>
                                        <td>
                                            @if($log->admin)
                                                <strong>{{ $log->admin->name }}</strong><br>
                                                <small class="text-muted">{{ $log->admin->email }}</small>
                                            @else
                                                <span class="text-muted">System</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $badgeClass = match($log->action) {
                                                    'created' => 'success',
                                                    'updated' => 'primary',
                                                    'deleted' => 'danger',
                                                    'verified' => 'info',
                                                    'promoted' => 'warning',
                                                    'logged_in' => 'success',
                                                    'logged_out' => 'secondary',
                                                    default => 'secondary'
                                                };
                                            @endphp
                                            <span class="badge bg-{{ $badgeClass }} badge-action">
                                                {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($log->model_type && $log->model_id)
                                                {{ class_basename($log->model_type) }} #{{ $log->model_id }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div style="max-width: 300px;">
                                                {{ Str::limit($log->description, 100) }}
                                            </div>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $log->ip_address }}</small>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.audit-trail.show', $log) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                            <div class="text-muted">No activity logs found</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
<!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $logs->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
            </div>
        </div>
    </div>
</div>
@endsection
