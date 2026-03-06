<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\TimeEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimeEntryController extends Controller
{
    public function index(Project $project)
    {
        $timeEntries = $project->timeEntries()
            ->with(['user', 'task'])
            ->orderByDesc('started_at')
            ->paginate(20);

        $stats = [
            'total_minutes' => $project->timeEntries()->sum('duration_minutes'),
            'billable_minutes' => $project->timeEntries()->where('is_billable', true)->sum('duration_minutes'),
            'total_amount' => $project->timeEntries()->selectRaw('SUM(duration_minutes / 60 * hourly_rate) as total')->value('total') ?? 0,
            'entries_count' => $project->timeEntries()->count(),
        ];

        $tasks = $project->tasks()->pluck('title', 'id');

        return view('time-tracking.index', compact('project', 'timeEntries', 'stats', 'tasks'));
    }

    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'task_id' => 'nullable|exists:tasks,id',
            'description' => 'nullable|string',
            'started_at' => 'required|date',
            'ended_at' => 'required|date|after:started_at',
            'is_billable' => 'boolean',
            'hourly_rate' => 'nullable|numeric|min:0',
        ]);

        $start = \Carbon\Carbon::parse($validated['started_at']);
        $end = \Carbon\Carbon::parse($validated['ended_at']);
        $validated['duration_minutes'] = (int) $start->diffInMinutes($end);
        $validated['project_id'] = $project->id;
        $validated['user_id'] = Auth::id();
        $validated['is_billable'] = $request->boolean('is_billable', true);
        $validated['hourly_rate'] = $validated['hourly_rate'] ?? 0;

        TimeEntry::create($validated);

        return back()->with('success', 'Time entry added successfully!');
    }

    public function update(Request $request, Project $project, TimeEntry $timeEntry)
    {
        $validated = $request->validate([
            'description' => 'nullable|string',
            'started_at' => 'required|date',
            'ended_at' => 'required|date|after:started_at',
            'is_billable' => 'boolean',
            'hourly_rate' => 'nullable|numeric|min:0',
        ]);

        $start = \Carbon\Carbon::parse($validated['started_at']);
        $end = \Carbon\Carbon::parse($validated['ended_at']);
        $validated['duration_minutes'] = (int) $start->diffInMinutes($end);
        $validated['is_billable'] = $request->boolean('is_billable', true);

        $timeEntry->update($validated);

        return back()->with('success', 'Time entry updated successfully!');
    }

    public function destroy(Project $project, TimeEntry $timeEntry)
    {
        $timeEntry->delete();
        return back()->with('success', 'Time entry deleted!');
    }
}
