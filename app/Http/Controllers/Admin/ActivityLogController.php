<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Traits\HandlesSorting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    use HandlesSorting;

    public function index(Request $request): View
    {
        $search = $request->input('search');

        $query = ActivityLog::with('user');

        $query = $this->applySearch($query, $search, ['action', 'description']);
        $query = $this->applySorting($query, $request, ['action', 'created_at'], 'created_at', 'desc');
        $logs = $query->paginate(50);

        return view('admin.activity-logs.index', compact('logs', 'request'));
    }

    public function show(ActivityLog $activityLog): View
    {
        $activityLog->load('user');
        return view('admin.activity-logs.show', ['log' => $activityLog]);
    }

    public function userLogs(Request $request, \App\Models\User $user): View
    {
        $search = $request->input('search');

        $query = ActivityLog::where('user_id', $user->id)
            ->with('user');

        $query = $this->applySearch($query, $search, ['action', 'description']);
        $query = $this->applySorting($query, $request, ['action', 'created_at'], 'created_at', 'desc');
        $logs = $query->paginate(50);

        return view('admin.activity-logs.index', compact('logs', 'user', 'request'));
    }
}
