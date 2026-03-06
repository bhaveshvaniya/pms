@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <span class="current">Dashboard</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Welcome back, {{ auth()->user()->name }}! Here's what's happening.</p>
    </div>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Project
    </a>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-folder"></i></div>
        <div>
            <div class="stat-value">{{ $stats['total_projects'] }}</div>
            <div class="stat-label">Total Projects</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div>
            <div class="stat-value">{{ $stats['active_projects'] }}</div>
            <div class="stat-label">Active Projects</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-tasks"></i></div>
        <div>
            <div class="stat-value">{{ $stats['pending_tasks'] }}</div>
            <div class="stat-label">Pending Tasks</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-clock"></i></div>
        <div>
            <div class="stat-value">{{ $stats['total_hours'] }}h</div>
            <div class="stat-label">Hours Tracked</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check"></i></div>
        <div>
            <div class="stat-value">{{ $stats['completed_tasks'] }}</div>
            <div class="stat-label">Completed Tasks</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-video"></i></div>
        <div>
            <div class="stat-value">{{ $stats['upcoming_meetings'] }}</div>
            <div class="stat-label">Upcoming Meetings</div>
        </div>
    </div>
</div>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
    <!-- Recent Projects -->
    <div class="card" style="grid-column: span 2;">
        <div class="card-header">
            <div class="card-title">Recent Projects</div>
            <a href="{{ route('projects.index') }}" class="btn btn-outline btn-sm">View All</a>
        </div>
        @if($recentProjects->count())
        <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; padding: 20px;">
            @foreach($recentProjects as $project)
            <a href="{{ route('projects.show', $project) }}" class="project-card">
                <div class="project-color-bar" style="background: {{ $project->color }}"></div>
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:6px;">
                    <div class="project-name">{{ $project->name }}</div>
                    <span class="badge badge-{{ $project->status === 'active' ? 'success' : ($project->status === 'completed' ? 'info' : 'warning') }}">
                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                    </span>
                </div>
                <div class="project-desc">{{ $project->description ?? 'No description' }}</div>
                <div class="progress" style="margin-bottom:10px;">
                    <div class="progress-bar" style="width: {{ $project->progress }}%"></div>
                </div>
                <div class="project-meta">
                    <span><i class="fas fa-tasks" style="margin-right:4px; color: var(--gray-400)"></i>{{ $project->tasks_count }} tasks</span>
                    @if($project->end_date)
                    <span><i class="fas fa-calendar" style="margin-right:4px; color: var(--gray-400)"></i>{{ $project->end_date->format('M j, Y') }}</span>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-folder-open"></i></div>
            <div class="empty-title">No projects yet</div>
            <div class="empty-text">Create your first project to get started</div>
            <a href="{{ route('projects.create') }}" class="btn btn-primary">Create Project</a>
        </div>
        @endif
    </div>
</div>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <!-- My Tasks -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">My Tasks</div>
        </div>
        @if($myTasks->count())
        <div>
            @foreach($myTasks as $task)
            <div style="padding: 12px 16px; border-bottom: 1px solid var(--gray-100); display:flex; align-items:flex-start; gap:10px;">
                <div style="width: 6px; height: 6px; border-radius: 50%; background: {{ $task->status === 'done' ? '#10b981' : ($task->status === 'in_progress' ? '#6366f1' : '#94a3b8') }}; margin-top: 6px; flex-shrink: 0;"></div>
                <div style="flex:1; min-width:0;">
                    <div style="font-size:13px; font-weight:500; color: var(--gray-800); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $task->title }}</div>
                    <div style="font-size:11px; color: var(--gray-500); margin-top:2px;">{{ $task->project->name }}</div>
                </div>
                <div>
                    @if($task->due_date)
                    <span style="font-size: 11px; color: {{ $task->due_date->isPast() ? 'var(--danger)' : 'var(--gray-500)' }}">
                        {{ $task->due_date->format('M j') }}
                    </span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state" style="padding: 30px;">
            <div class="empty-title" style="font-size:14px;">No pending tasks</div>
            <div class="empty-text">You're all caught up!</div>
        </div>
        @endif
    </div>

    <!-- Upcoming Meetings -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">Upcoming Meetings</div>
        </div>
        @if($upcomingMeetings->count())
        <div>
            @foreach($upcomingMeetings as $meeting)
            <div style="padding: 12px 16px; border-bottom: 1px solid var(--gray-100);">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
                    <div style="font-size:13px; font-weight:500;">{{ $meeting->title }}</div>
                    <span class="badge badge-{{ $meeting->type === 'online' ? 'info' : 'secondary' }}">
                        {{ ucfirst($meeting->type) }}
                    </span>
                </div>
                <div style="font-size:12px; color: var(--gray-500);">
                    <i class="fas fa-calendar" style="margin-right:4px;"></i>
                    {{ $meeting->scheduled_at->format('M j, Y H:i') }} &nbsp;|&nbsp;
                    {{ $meeting->project->name }}
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state" style="padding: 30px;">
            <div class="empty-title" style="font-size:14px;">No upcoming meetings</div>
            <div class="empty-text">You have a clear schedule!</div>
        </div>
        @endif
    </div>
</div>
@endsection
