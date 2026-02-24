<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user');

        // Auto-filter based on user role
        if (auth()->user()->role !== 'superadmin') {
            $query->where('user_id', auth()->id());
        }

        // Filter by user (only for superadmin)
        if ($request->user_id && auth()->user()->role === 'superadmin') {
            $query->where('user_id', $request->user_id);
        }

        // Filter by module
        if ($request->module) {
            $query->where('module', $request->module);
        }

        // Filter by action
        if ($request->action) {
            $query->where('action', $request->action);
        }

        // Filter by date range
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $activityLogs = $query->orderBy('created_at', 'desc')->paginate(50);

        // Get users for filter (only for superadmin)
        $users = [];
        if (auth()->user()->role === 'superadmin') {
            $users = \App\Models\User::orderBy('name')->get();
        }

        $modules = ActivityLog::distinct()->pluck('module')->filter();
        $actions = ActivityLog::distinct()->pluck('action')->filter();

        return view('activity-logs.index', compact('activityLogs', 'users', 'modules', 'actions'));
    }

    public function show(ActivityLog $activityLog)
    {
        // Check if user can view this log
        if (auth()->user()->role !== 'superadmin' && $activityLog->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }
        
        $activityLog->load('user');
        return view('activity-logs.show', compact('activityLog'));
    }
}
