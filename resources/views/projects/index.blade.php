@extends('layouts.app')
@section('title', 'Projects')
@section('breadcrumb')
    <span class="current">Projects</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Projects</h1>
        <p class="page-subtitle">Manage all your projects in one place</p>
    </div>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Project
    </a>
</div>

<!-- Stats -->
<div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-folder"></i></div>
        <div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-label">Total</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-play-circle"></i></div>
        <div>
            <div class="stat-value">{{ $stats['active'] }}</div>
            <div class="stat-label">Active</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-check-circle"></i></div>
        <div>
            <div class="stat-value">{{ $stats['completed'] }}</div>
            <div class="stat-label">Completed</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-pause-circle"></i></div>
        <div>
            <div class="stat-value">{{ $stats['on_hold'] }}</div>
            <div class="stat-label">On Hold</div>
        </div>
    </div>
</div>

@if($projects->count())
<div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px;">
    @foreach($projects as $project)
    <div class="project-card" style="position:relative;">
        <div class="project-color-bar" style="background: {{ $project->color }}"></div>
        <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:8px;">
            <a href="{{ route('projects.show', $project) }}" style="text-decoration:none; color:inherit; flex:1; min-width:0;">
                <div class="project-name">{{ $project->name }}</div>
            </a>
            <div style="display:flex; gap:4px; flex-shrink:0;">
                <span class="badge badge-{{ str_replace(['active','on_hold','completed','cancelled'], ['success','warning','info','danger'], $project->status) }}">
                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                </span>
            </div>
        </div>
        <div class="project-desc">{{ $project->description ?? 'No description provided.' }}</div>
        
        <!-- Progress -->
        <div style="margin: 12px 0 8px;">
            <div style="display:flex; justify-content:space-between; font-size:12px; color:var(--gray-500); margin-bottom:5px;">
                <span>Progress</span>
                <span>{{ $project->progress }}%</span>
            </div>
            <div class="progress">
                <div class="progress-bar {{ $project->progress >= 100 ? 'green' : ($project->progress >= 50 ? '' : 'yellow') }}"
                     style="width: {{ $project->progress }}%"></div>
            </div>
        </div>

        <div class="project-meta">
            <div style="display:flex; align-items:center; gap:12px;">
                <span><i class="fas fa-tasks" style="color:var(--gray-400); margin-right:3px;"></i>{{ $project->tasks_count }}</span>
                <span><i class="fas fa-file" style="color:var(--gray-400); margin-right:3px;"></i>{{ $project->documents_count }}</span>
                <span><i class="fas fa-video" style="color:var(--gray-400); margin-right:3px;"></i>{{ $project->meetings_count }}</span>
            </div>
            @if($project->end_date)
            <span style="{{ $project->end_date->isPast() && $project->status !== 'completed' ? 'color: var(--danger)' : '' }}">
                <i class="fas fa-calendar" style="margin-right:3px;"></i>{{ $project->end_date->format('M j, Y') }}
            </span>
            @endif
        </div>

        @if($project->manager)
        <div style="margin-top:12px; padding-top:12px; border-top: 1px solid var(--gray-100); display:flex; align-items:center; justify-content:space-between;">
            <div style="display:flex; align-items:center; gap:6px;">
                <img src="{{ $project->manager->avatar_url }}" class="avatar" style="width:22px; height:22px;">
                <span style="font-size:12px; color:var(--gray-600);">{{ $project->manager->name }}</span>
            </div>
            @if($project->budget > 0)
            <span style="font-size:12px; color:var(--gray-500);">
                ${{ number_format($project->budget_spent) }} / ${{ number_format($project->budget) }}
            </span>
            @endif
        </div>
        @endif

        <!-- Actions -->
        <div style="position:absolute; top:16px; right:16px; display:flex; gap:4px;" x-data="{ open: false }">
            <button @click.stop="open = !open" class="btn btn-outline btn-icon btn-sm">
                <i class="fas fa-ellipsis-v"></i>
            </button>
            <div x-show="open" @click.away="open = false"
                 style="position:absolute; right:0; top:36px; background:white; border:1px solid var(--gray-200); border-radius:8px; box-shadow:var(--shadow); min-width:130px; z-index:10; overflow:hidden;">
                <a href="{{ route('projects.edit', $project) }}"
                   style="display:flex; align-items:center; gap:8px; padding:9px 14px; font-size:13px; color:var(--gray-700); text-decoration:none; transition:background 0.2s;"
                   onmouseover="this.style.background='var(--gray-50)'" onmouseout="this.style.background='white'">
                    <i class="fas fa-edit" style="color:var(--gray-400); width:14px;"></i> Edit
                </a>
                <form action="{{ route('projects.destroy', $project) }}" method="POST"
                      onsubmit="return confirm('Delete this project?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            style="display:flex; align-items:center; gap:8px; padding:9px 14px; font-size:13px; color:var(--danger); background:none; border:none; width:100%; cursor:pointer; transition:background 0.2s;"
                            onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='white'">
                        <i class="fas fa-trash" style="width:14px;"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div style="margin-top:20px;">
    {{ $projects->links() }}
</div>
@else
<div class="card">
    <div class="empty-state">
        <div class="empty-icon"><i class="fas fa-folder-open"></i></div>
        <div class="empty-title">No projects found</div>
        <div class="empty-text">Create your first project to start managing tasks, time, and budget.</div>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create First Project
        </a>
    </div>
</div>
@endif
@endsection
