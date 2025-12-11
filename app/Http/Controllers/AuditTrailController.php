<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Admin;
use Illuminate\Http\Request;

class AuditTrailController extends Controller
{
    /**
     * Display a listing of the audit trail logs.
     */
    public function index(Request $request)
    {
        // Get unique actions for filter dropdown
        $actions = ActivityLog::distinct()->pluck('action')->sort();

        // Get all admins for filter dropdown
        $admins = Admin::orderBy('name')->get();

        // Get unique model types for filter dropdown
        $modelTypes = ActivityLog::whereNotNull('model_type')
            ->distinct()
            ->pluck('model_type')
            ->sort();

        // Build query with filters
        $query = ActivityLog::with('admin')
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('admin_id')) {
            $query->where('admin_id', $request->admin_id);
        }

        if ($request->filled('model_type')) {
            $query->where('model_type', $request->model_type);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $logs = $query->paginate(10);

        return view('admin.audit-trail.index', compact('logs', 'actions', 'admins', 'modelTypes'));
    }

    /**
     * Display the specified audit trail log.
     */
    public function show(ActivityLog $log)
    {
        $log->load('admin');

        return view('admin.audit-trail.show', compact('log'));
    }
}
