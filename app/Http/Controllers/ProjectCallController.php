<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectCall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectCallController extends Controller
{
    public function index(Project $project)
    {
        $calls = $project->calls()
            ->with(['creator', 'participants'])
            ->orderByDesc('started_at')
            ->paginate(15);

        $users = $project->members()->get();

        return view('calls.index', compact('project', 'calls', 'users'));
    }

    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'started_at' => 'required|date',
            'duration_minutes' => 'nullable|integer|min:0',
            'type' => 'required|in:internal,client,vendor',
            'status' => 'required|in:scheduled,completed,missed',
            'notes' => 'nullable|string',
            'recording_url' => 'nullable|url',
            'participants' => 'nullable|array',
            'participants.*' => 'exists:users,id',
        ]);

        $validated['project_id'] = $project->id;
        $validated['created_by'] = Auth::id();

        $call = ProjectCall::create($validated);

        if (!empty($validated['participants'])) {
            $call->participants()->attach($validated['participants']);
        }

        return back()->with('success', 'Call logged successfully!');
    }

    public function update(Request $request, Project $project, ProjectCall $call)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'started_at' => 'required|date',
            'duration_minutes' => 'nullable|integer|min:0',
            'status' => 'required|in:scheduled,completed,missed',
            'notes' => 'nullable|string',
            'recording_url' => 'nullable|url',
        ]);

        $call->update($validated);

        return back()->with('success', 'Call updated successfully!');
    }

    public function destroy(Project $project, ProjectCall $call)
    {
        $call->delete();
        return back()->with('success', 'Call deleted!');
    }
}
