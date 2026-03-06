<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with(['manager', 'members', 'tasks'])
            ->withCount(['tasks', 'documents', 'meetings'])
            ->latest()
            ->paginate(12);

        $stats = [
            'total' => Project::count(),
            'active' => Project::where('status', 'active')->count(),
            'completed' => Project::where('status', 'completed')->count(),
            'on_hold' => Project::where('status', 'on_hold')->count(),
        ];

        return view('projects.index', compact('projects', 'stats'));
    }

    public function create()
    {
        $users = User::all();
        return view('projects.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,on_hold,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'color' => 'nullable|string|max:7',
            'manager_id' => 'nullable|exists:users,id',
            'members' => 'nullable|array',
            'members.*' => 'exists:users,id',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['budget'] = $validated['budget'] ?? 0;
        $validated['color'] = $validated['color'] ?? '#6366f1';

        $project = Project::create($validated);

        if (!empty($validated['members'])) {
            $project->members()->attach($validated['members'], ['role' => 'member']);
        }

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project created successfully!');
    }

    public function show(Project $project)
    {
        $project->load([
            'manager', 'members', 'tasks.assignee', 'tasks.subtasks',
            'timeEntries.user', 'meetings', 'calls', 'documents', 'budgetItems'
        ]);

        $taskStats = [
            'total' => $project->tasks->count(),
            'todo' => $project->tasks->where('status', 'todo')->count(),
            'in_progress' => $project->tasks->where('status', 'in_progress')->count(),
            'review' => $project->tasks->where('status', 'review')->count(),
            'done' => $project->tasks->where('status', 'done')->count(),
        ];

        $totalTime = $project->timeEntries->sum('duration_minutes');
        $totalBudget = $project->budgetItems->sum('actual_amount');

        return view('projects.show', compact('project', 'taskStats', 'totalTime', 'totalBudget'));
    }

    public function edit(Project $project)
    {
        $users = User::all();
        $project->load('members');
        return view('projects.edit', compact('project', 'users'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,on_hold,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'color' => 'nullable|string|max:7',
            'manager_id' => 'nullable|exists:users,id',
            'progress' => 'nullable|integer|min:0|max:100',
            'members' => 'nullable|array',
            'members.*' => 'exists:users,id',
        ]);

        $project->update($validated);

        if (isset($validated['members'])) {
            $project->members()->sync(
                collect($validated['members'])->mapWithKeys(fn($id) => [$id => ['role' => 'member']])->toArray()
            );
        }

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully!');
    }
}
