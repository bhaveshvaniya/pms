<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\Subtask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Project $project)
    {
        $tasks = $project->tasks()
            ->with(['assignee', 'subtasks', 'timeEntries'])
            ->withCount('subtasks')
            ->orderBy('order')
            ->get();

        $users = $project->members()->get()->merge(
            collect([$project->manager])->filter()
        )->unique('id');

        return view('tasks.index', compact('project', 'tasks', 'users'));
    }

    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:todo,in_progress,review,done',
            'priority' => 'required|in:low,medium,high,urgent',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'estimated_hours' => 'nullable|integer|min:0',
        ]);

        $validated['project_id'] = $project->id;
        $validated['created_by'] = Auth::id();
        $validated['order'] = $project->tasks()->max('order') + 1;

        $task = Task::create($validated);

        if ($request->expectsJson()) {
            return response()->json(['task' => $task->load('assignee'), 'message' => 'Task created!']);
        }

        return redirect()->route('projects.tasks.index', $project)
            ->with('success', 'Task created successfully!');
    }

    public function update(Request $request, Project $project, Task $task)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|required|in:todo,in_progress,review,done',
            'priority' => 'sometimes|required|in:low,medium,high,urgent',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'estimated_hours' => 'nullable|integer|min:0',
            'progress' => 'nullable|integer|min:0|max:100',
        ]);

        $task->update($validated);

        if ($request->expectsJson()) {
            return response()->json(['task' => $task->load('assignee'), 'message' => 'Task updated!']);
        }

        return back()->with('success', 'Task updated successfully!');
    }

    public function destroy(Project $project, Task $task)
    {
        $task->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Task deleted!']);
        }

        return back()->with('success', 'Task deleted successfully!');
    }

    // Subtask methods
    public function storeSubtask(Request $request, Project $project, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
        ]);

        $validated['task_id'] = $task->id;
        $validated['order'] = $task->subtasks()->max('order') + 1;

        $subtask = Subtask::create($validated);

        return response()->json(['subtask' => $subtask->load('assignee'), 'message' => 'Subtask created!']);
    }

    public function updateSubtask(Request $request, Project $project, Task $task, Subtask $subtask)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'is_completed' => 'sometimes|boolean',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
        ]);

        $subtask->update($validated);

        // Update task progress based on subtasks
        $total = $task->subtasks()->count();
        $completed = $task->subtasks()->where('is_completed', true)->count();
        if ($total > 0) {
            $task->update(['progress' => intval(($completed / $total) * 100)]);
        }

        return response()->json(['subtask' => $subtask, 'message' => 'Subtask updated!']);
    }

    public function destroySubtask(Project $project, Task $task, Subtask $subtask)
    {
        $subtask->delete();
        return response()->json(['message' => 'Subtask deleted!']);
    }
}
