@extends('layouts.admin')
@section('title', 'Audit Trail - Log Details')

@push('styles')
<style>
    .detail-card {
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    .detail-label {
        font-weight: 600;
        color: #495057;
        min-width: 120px;
    }
    .detail-value {
        color: #212529;
    }
    .badge-action {
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
    }
    .json-data {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        padding: 1rem;
        font-family: 'Courier New', monospace;
        font-size: 0.875rem;
        white-space: pre-wrap;
        word-break: break-all;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1">
                        <i class="fas fa-eye me-2 text-primary"></i>
                        Audit Log Details
                    </h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.home') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.audit-trail.index') }}">Audit Trail</a>
                            </li>
                            <li class="breadcrumb-item active">Log #{{ $log->id }}</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('admin.audit-trail.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Audit Trail
                </a>
            </div>

            <!-- Log Details -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card detail-card">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                Log Information
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <span class="detail-label">Log ID:</span>
                                </div>
                                <div class="col-sm-9">
                                    <span class="detail-value">#{{ $log->id }}</span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <span class="detail-label">Timestamp:</span>
                                </div>
                                <div class="col-sm-9">
                                    <span class="detail-value">
                                        {{ $log->created_at->format('l, F j, Y \a\t g:i:s A') }}
                                        <br>
                                        <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                                    </span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <span class="detail-label">Admin:</span>
                                </div>
                                <div class="col-sm-9">
                                    @if($log->admin)
                                        <span class="detail-value">
                                            <strong>{{ $log->admin->name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $log->admin->email }}</small>
                                        </span>
                                    @else
                                        <span class="detail-value text-muted">System</span>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <span class="detail-label">Action:</span>
                                </div>
                                <div class="col-sm-9">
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
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <span class="detail-label">Model:</span>
                                </div>
                                <div class="col-sm-9">
                                    @if($log->model_type && $log->model_id)
                                        <span class="detail-value">
                                            {{ class_basename($log->model_type) }} #{{ $log->model_id }}
                                        </span>
                                    @else
                                        <span class="detail-value text-muted">-</span>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <span class="detail-label">IP Address:</span>
                                </div>
                                <div class="col-sm-9">
                                    <span class="detail-value">{{ $log->ip_address ?: 'N/A' }}</span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <span class="detail-label">User Agent:</span>
                                </div>
                                <div class="col-sm-9">
                                    <span class="detail-value">{{ $log->user_agent ?: 'N/A' }}</span>
                                </div>
                            </div>

                            <div class="row mb-0">
                                <div class="col-sm-3">
                                    <span class="detail-label">Description:</span>
                                </div>
                                <div class="col-sm-9">
                                    <span class="detail-value">{{ $log->description }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Additional Data -->
                    @if($log->old_values || $log->new_values)
                        <div class="card detail-card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-code me-2"></i>
                                    Change Data
                                </h6>
                            </div>
                            <div class="card-body">
                                @if($log->old_values)
                                    <h6 class="text-danger">Old Values:</h6>
                                    <div class="json-data mb-3">
                                        {{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
                                    </div>
                                @endif

                                @if($log->new_values)
                                    <h6 class="text-success">New Values:</h6>
                                    <div class="json-data">
                                        {{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Quick Actions -->
                    <div class="card detail-card">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-bolt me-2"></i>
                                Quick Actions
                            </h6>
                        </div>
                        <div class="card-body">
                            <a href="{{ route('admin.audit-trail.index') }}" class="btn btn-outline-primary w-100 mb-2">
                                <i class="fas fa-list me-2"></i>View All Logs
                            </a>

                            @if($log->admin)
                                <a href="{{ route('admin.profile.edit') }}" class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-user me-2"></i>View Admin Profile
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
