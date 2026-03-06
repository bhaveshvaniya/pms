<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MeetingController extends Controller
{
    public function index(Project $project)
    {
        $meetings = $project->meetings()
            ->with(['creator', 'attendees'])
            ->orderByDesc('scheduled_at')
            ->paginate(15);

        $users = $project->members()->get();

        return view('meetings.index', compact('project', 'meetings', 'users'));
    }

    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'scheduled_at' => 'required|date',
            'duration_minutes' => 'required|integer|min:1',
            'location' => 'nullable|string',
            'meeting_link' => 'nullable|url',
            'type' => 'required|in:online,in_person,hybrid',
            'attendees' => 'nullable|array',
            'attendees.*' => 'exists:users,id',
        ]);

        $validated['project_id'] = $project->id;
        $validated['created_by'] = Auth::id();
        $validated['status'] = 'scheduled';

        $meeting = Meeting::create($validated);

        if (!empty($validated['attendees'])) {
            $meeting->attendees()->attach($validated['attendees'], ['status' => 'pending']);
        }

        return back()->with('success', 'Meeting scheduled successfully!');
    }

    public function update(Request $request, Project $project, Meeting $meeting)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'scheduled_at' => 'required|date',
            'duration_minutes' => 'required|integer|min:1',
            'status' => 'required|in:scheduled,completed,cancelled',
            'notes' => 'nullable|string',
            'action_items' => 'nullable|string',
            'meeting_link' => 'nullable|url',
        ]);

        $meeting->update($validated);

        return back()->with('success', 'Meeting updated successfully!');
    }

    public function destroy(Project $project, Meeting $meeting)
    {
        $meeting->delete();
        return back()->with('success', 'Meeting deleted!');
    }
}
