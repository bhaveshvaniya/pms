@extends('layouts.app')
@section('title', isset($project) ? 'Edit Project' : 'New Project')
@section('breadcrumb')
    <a href="{{ route('projects.index') }}">Projects</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <span class="current">{{ isset($project) ? 'Edit' : 'New Project' }}</span>
@endsection

@section('content')
<div style="max-width: 700px;">
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ isset($project) ? 'Edit Project' : 'New Project' }}</h1>
            <p class="page-subtitle">{{ isset($project) ? 'Update project details' : 'Fill in the details to create a new project' }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ isset($project) ? route('projects.update', $project) : route('projects.store') }}" method="POST">
                @csrf
                @if(isset($project)) @method('PUT') @endif

                <div class="form-group">
                    <label class="form-label">Project Name *</label>
                    <input type="text" name="name" class="form-control" required
                           value="{{ old('name', $project->name ?? '') }}"
                           placeholder="e.g. Website Redesign">
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"
                              placeholder="Describe the project goals and scope...">{{ old('description', $project->description ?? '') }}</textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Status *</label>
                        <select name="status" class="form-control" required>
                            @foreach(['active' => 'Active', 'on_hold' => 'On Hold', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $val => $label)
                            <option value="{{ $val }}" {{ old('status', $project->status ?? 'active') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Priority *</label>
                        <select name="priority" class="form-control" required>
                            @foreach(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'] as $val => $label)
                            <option value="{{ $val }}" {{ old('priority', $project->priority ?? 'medium') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control"
                               value="{{ old('start_date', isset($project) && $project->start_date ? $project->start_date->format('Y-m-d') : '') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control"
                               value="{{ old('end_date', isset($project) && $project->end_date ? $project->end_date->format('Y-m-d') : '') }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Budget ($)</label>
                        <input type="number" name="budget" class="form-control" min="0" step="0.01"
                               value="{{ old('budget', $project->budget ?? '') }}"
                               placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Project Color</label>
                        <input type="color" name="color" class="form-control" style="height:40px; cursor:pointer;"
                               value="{{ old('color', $project->color ?? '#6366f1') }}">
                    </div>
                </div>

                @if(isset($project))
                <div class="form-group">
                    <label class="form-label">Progress ({{ old('progress', $project->progress ?? 0) }}%)</label>
                    <input type="range" name="progress" class="form-control" min="0" max="100"
                           value="{{ old('progress', $project->progress ?? 0) }}"
                           oninput="this.previousElementSibling.textContent = 'Progress (' + this.value + '%)'">
                </div>
                @endif

                <div class="form-group">
                    <label class="form-label">Project Manager</label>
                    <select name="manager_id" class="form-control">
                        <option value="">Select Manager</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('manager_id', $project->manager_id ?? '') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} - {{ $user->email }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Team Members</label>
                    <div style="border:1px solid var(--gray-300); border-radius: var(--border-radius-sm); max-height: 200px; overflow-y:auto; padding: 8px;">
                        @foreach($users as $user)
                        <label style="display:flex; align-items:center; gap:8px; padding:6px 8px; cursor:pointer; border-radius:6px; transition: background 0.2s;"
                               onmouseover="this.style.background='var(--gray-50)'" onmouseout="this.style.background='white'">
                            <input type="checkbox" name="members[]" value="{{ $user->id }}"
                                   {{ isset($project) && $project->members->contains($user->id) ? 'checked' : '' }}>
                            <img src="{{ $user->avatar_url }}" class="avatar" style="width:24px; height:24px;">
                            <span style="font-size:13px;">{{ $user->name }}</span>
                            <span style="font-size:11px; color:var(--gray-400); margin-left:auto;">{{ $user->email }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:8px;">
                    <a href="{{ route('projects.index') }}" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        {{ isset($project) ? 'Update Project' : 'Create Project' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
