<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\TimeEntry;
use App\Models\Meeting;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_projects' => Project::count(),
            'active_projects' => Project::where('status', 'active')->count(),
            'total_tasks' => Task::count(),
            'pending_tasks' => Task::whereIn('status', ['todo', 'in_progress'])->count(),
            'completed_tasks' => Task::where('status', 'done')->count(),
            'total_hours' => round(TimeEntry::sum('duration_minutes') / 60, 1),
            'upcoming_meetings' => Meeting::where('scheduled_at', '>=', now())
                ->where('status', 'scheduled')->count(),
        ];

        $recentProjects = Project::with(['manager', 'tasks'])
            ->withCount('tasks')
            ->latest()
            ->take(6)
            ->get();

        $myTasks = Task::where('assigned_to', Auth::id())
            ->whereIn('status', ['todo', 'in_progress'])
            ->with('project')
            ->orderBy('due_date')
            ->take(8)
            ->get();

        $upcomingMeetings = Meeting::with('project')
            ->where('scheduled_at', '>=', now())
            ->where('status', 'scheduled')
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        $recentActivity = collect();

        return view('dashboard.index', compact(
            'stats', 'recentProjects', 'myTasks', 'upcomingMeetings'
        ));
    }
}
