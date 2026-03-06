@extends('layouts.app')
@section('title', $project->name)
@section('breadcrumb')
    <a href="{{ route('projects.index') }}">Projects</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <span class="current">{{ Str::limit($project->name, 25) }}</span>
@endsection

@section('content')
<!-- Project Header -->
<div style="background: white; border: 1px solid var(--gray-200); border-radius: var(--border-radius); padding: 24px; margin-bottom: 20px;">
    <div style="display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:12px;">
        <div style="display:flex; align-items:flex-start; gap:16px;">
            <div style="width:48px; height:48px; border-radius:12px; background:{{ $project->color }}; display:flex; align-items:center; justify-content:center; color:white; font-size:20px; font-weight:700; flex-shrink:0;">
                {{ strtoupper(substr($project->name, 0, 1)) }}
            </div>
            <div>
                <h1 style="font-size:20px; font-weight:700; color:var(--gray-900); margin-bottom:4px;">{{ $project->name }}</h1>
                @if($project->description)
                <p style="font-size:13px; color:var(--gray-500); max-width:600px;">{{ $project->description }}</p>
                @endif
                <div style="display:flex; align-items:center; gap:8px; margin-top:8px; flex-wrap:wrap;">
                    <span class="badge badge-{{ str_replace(['active','on_hold','completed','cancelled'], ['success','warning','info','danger'], $project->status) }}">
                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                    </span>
                    <span class="badge badge-{{ str_replace(['urgent','high','medium','low'], ['danger','warning','info','secondary'], $project->priority) }}">
                        {{ ucfirst($project->priority) }} Priority
                    </span>
                    @if($project->end_date)
                    <span style="font-size:12px; color:var(--gray-500);">
                        <i class="fas fa-calendar"></i> Due {{ $project->end_date->format('M j, Y') }}
                    </span>
                    @endif
                </div>
            </div>
        </div>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
        </div>
    </div>

    <!-- Progress -->
    <div style="margin-top:20px;">
        <div style="display:flex; justify-content:space-between; font-size:12px; color:var(--gray-500); margin-bottom:6px;">
            <span>Overall Progress</span>
            <span>{{ $project->progress }}%</span>
        </div>
        <div class="progress" style="height: 8px;">
            <div class="progress-bar {{ $project->progress >= 100 ? 'green' : '' }}" style="width: {{ $project->progress }}%"></div>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-tasks"></i></div>
        <div>
            <div class="stat-value">{{ $taskStats['total'] }}</div>
            <div class="stat-label">Total Tasks</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check"></i></div>
        <div>
            <div class="stat-value">{{ $taskStats['done'] }}</div>
            <div class="stat-label">Completed</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-clock"></i></div>
        <div>
            <div class="stat-value">{{ round($totalTime / 60, 1) }}h</div>
            <div class="stat-label">Time Logged</div>
        </div>
    </div>
    @if($project->budget > 0)
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-dollar-sign"></i></div>
        <div>
            <div class="stat-value">${{ number_format($project->budget_spent) }}</div>
            <div class="stat-label">Budget Used</div>
        </div>
    </div>
    @endif
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
        <div>
            <div class="stat-value">{{ $project->members->count() }}</div>
            <div class="stat-label">Team Members</div>
        </div>
    </div>
</div>

<!-- Navigation Tabs -->
<div class="tabs" style="margin-bottom: 20px;">
    <a href="{{ route('projects.show', $project) }}" class="tab active"><i class="fas fa-chart-bar"></i> Overview</a>
    <a href="{{ route('projects.tasks.index', $project) }}" class="tab"><i class="fas fa-tasks"></i> Tasks ({{ $taskStats['total'] }})</a>
    <a href="{{ route('projects.time.index', $project) }}" class="tab"><i class="fas fa-clock"></i> Time</a>
    <a href="{{ route('projects.meetings.index', $project) }}" class="tab"><i class="fas fa-video"></i> Meetings</a>
    <a href="{{ route('projects.calls.index', $project) }}" class="tab"><i class="fas fa-phone"></i> Calls</a>
    <a href="{{ route('projects.documents.index', $project) }}" class="tab"><i class="fas fa-file-alt"></i> Docs</a>
    <a href="{{ route('projects.budget.index', $project) }}" class="tab"><i class="fas fa-dollar-sign"></i> Budget</a>
</div>

<div style="display:grid; grid-template-columns: 2fr 1fr; gap: 20px;">
    <!-- Task Summary -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">Task Summary</div>
            <a href="{{ route('projects.tasks.index', $project) }}" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="card-body">
            @php
            $statuses = [
                'todo' => ['label' => 'To Do', 'color' => '#94a3b8', 'count' => $taskStats['todo']],
                'in_progress' => ['label' => 'In Progress', 'color' => '#6366f1', 'count' => $taskStats['in_progress']],
                'review' => ['label' => 'Review', 'color' => '#f59e0b', 'count' => $taskStats['review']],
                'done' => ['label' => 'Done', 'color' => '#10b981', 'count' => $taskStats['done']],
            ];
            @endphp
            @foreach($statuses as $status)
            <div style="display:flex; align-items:center; justify-content:space-between; padding: 10px 0; border-bottom: 1px solid var(--gray-100);">
                <div style="display:flex; align-items:center; gap:10px;">
                    <div style="width:10px; height:10px; border-radius:50%; background:{{ $status['color'] }};"></div>
                    <span style="font-size:13px; color:var(--gray-700);">{{ $status['label'] }}</span>
                </div>
                <div style="display:flex; align-items:center; gap:10px;">
                    <div class="progress" style="width:100px;">
                        <div class="progress-bar" style="width: {{ $taskStats['total'] > 0 ? ($status['count'] / $taskStats['total'] * 100) : 0 }}%; background: {{ $status['color'] }};"></div>
                    </div>
                    <span style="font-size:13px; font-weight:600; color:var(--gray-800); min-width:20px; text-align:right;">{{ $status['count'] }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Team & Info -->
    <div>
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header">
                <div class="card-title">Team Members</div>
            </div>
            <div class="card-body" style="padding: 12px;">
                @if($project->members->count())
                @foreach($project->members as $member)
                <div style="display:flex; align-items:center; gap:10px; padding: 8px 8px; border-radius:8px; transition: background 0.2s;"
                     onmouseover="this.style.background='var(--gray-50)'" onmouseout="this.style.background='white'">
                    <img src="{{ $member->avatar_url }}" class="avatar" style="width:34px; height:34px;">
                    <div>
                        <div style="font-size:13px; font-weight:500;">{{ $member->name }}</div>
                        <div style="font-size:11px; color:var(--gray-500);">{{ $member->email }}</div>
                    </div>
                    @if($project->manager_id === $member->id)
                    <span class="badge badge-primary" style="margin-left:auto;">Manager</span>
                    @endif
                </div>
                @endforeach
                @else
                <p style="font-size:13px; color:var(--gray-500); text-align:center; padding:16px 0;">No members assigned</p>
                @endif
            </div>
        </div>

        @if($project->budget > 0)
        <div class="card">
            <div class="card-header">
                <div class="card-title">Budget Overview</div>
            </div>
            <div class="card-body">
                <div style="margin-bottom:12px;">
                    <div style="display:flex; justify-content:space-between; font-size:12px; margin-bottom:4px;">
                        <span style="color:var(--gray-500);">Spent</span>
                        <span style="font-weight:600;">${{ number_format($project->budget_spent, 2) }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-size:12px; margin-bottom:8px;">
                        <span style="color:var(--gray-500);">Total Budget</span>
                        <span style="font-weight:600;">${{ number_format($project->budget, 2) }}</span>
                    </div>
                    <div class="progress">
                        @php $pct = $project->budget_usage_percent; @endphp
                        <div class="progress-bar {{ $pct >= 90 ? 'red' : ($pct >= 70 ? 'yellow' : 'green') }}"
                             style="width: {{ $pct }}%"></div>
                    </div>
                    <div style="font-size:11px; color:var(--gray-500); margin-top:4px; text-align:right;">{{ $pct }}% used</div>
                </div>
                <a href="{{ route('projects.budget.index', $project) }}" class="btn btn-outline btn-sm" style="width:100%; justify-content:center;">
                    View Budget Details
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Recent Activity -->
@if($project->tasks->count())
<div class="card" style="margin-top:20px;">
    <div class="card-header">
        <div class="card-title">Recent Tasks</div>
        <a href="{{ route('projects.tasks.index', $project) }}" class="btn btn-outline btn-sm">Manage Tasks</a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Assigned To</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Progress</th>
                </tr>
            </thead>
            <tbody>
                @foreach($project->tasks->take(5) as $task)
                <tr>
                    <td>
                        <div style="font-weight:500;">{{ $task->title }}</div>
                        @if($task->subtasks->count())
                        <div style="font-size:11px; color:var(--gray-500);">{{ $task->completed_subtasks_count }}/{{ $task->subtasks->count() }} subtasks</div>
                        @endif
                    </td>
                    <td>
                        @if($task->assignee)
                        <div style="display:flex; align-items:center; gap:6px;">
                            <img src="{{ $task->assignee->avatar_url }}" class="avatar" style="width:24px; height:24px;">
                            <span>{{ $task->assignee->name }}</span>
                        </div>
                        @else
                        <span style="color:var(--gray-400);">Unassigned</span>
                        @endif
                    </td>
                    <td><span class="badge badge-{{ str_replace(['todo','in_progress','review','done'], ['secondary','primary','warning','success'], $task->status) }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span></td>
                    <td>{{ $task->due_date ? $task->due_date->format('M j, Y') : '—' }}</td>
                    <td>
                        <div style="display:flex; align-items:center; gap:8px; min-width:80px;">
                            <div class="progress" style="flex:1;">
                                <div class="progress-bar" style="width: {{ $task->progress }}%"></div>
                            </div>
                            <span style="font-size:12px; color:var(--gray-500);">{{ $task->progress }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
