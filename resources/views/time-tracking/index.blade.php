@extends('layouts.app')
@section('title', 'Time Tracking - ' . $project->name)
@section('breadcrumb')
    <a href="{{ route('projects.index') }}">Projects</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <a href="{{ route('projects.show', $project) }}">{{ Str::limit($project->name, 20) }}</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <span class="current">Time Tracking</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Time Tracking</h1>
        <p class="page-subtitle">{{ $project->name }}</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('add-time-modal').style.display='flex'">
        <i class="fas fa-plus"></i> Log Time
    </button>
</div>

<!-- Tabs -->
<div class="tabs">
    <a href="{{ route('projects.show', $project) }}" class="tab"><i class="fas fa-chart-bar"></i> Overview</a>
    <a href="{{ route('projects.tasks.index', $project) }}" class="tab"><i class="fas fa-tasks"></i> Tasks</a>
    <a href="{{ route('projects.time.index', $project) }}" class="tab active"><i class="fas fa-clock"></i> Time</a>
    <a href="{{ route('projects.meetings.index', $project) }}" class="tab"><i class="fas fa-video"></i> Meetings</a>
    <a href="{{ route('projects.calls.index', $project) }}" class="tab"><i class="fas fa-phone"></i> Calls</a>
    <a href="{{ route('projects.documents.index', $project) }}" class="tab"><i class="fas fa-file-alt"></i> Docs</a>
    <a href="{{ route('projects.budget.index', $project) }}" class="tab"><i class="fas fa-dollar-sign"></i> Budget</a>
</div>

<!-- Stats -->
<div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-clock"></i></div>
        <div>
            <div class="stat-value">{{ round($stats['total_minutes'] / 60, 1) }}h</div>
            <div class="stat-label">Total Time</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-money-bill"></i></div>
        <div>
            <div class="stat-value">{{ round($stats['billable_minutes'] / 60, 1) }}h</div>
            <div class="stat-label">Billable Time</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-dollar-sign"></i></div>
        <div>
            <div class="stat-value">${{ number_format($stats['total_amount'], 0) }}</div>
            <div class="stat-label">Billable Amount</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="fas fa-list"></i></div>
        <div>
            <div class="stat-value">{{ $stats['entries_count'] }}</div>
            <div class="stat-label">Entries</div>
        </div>
    </div>
</div>

<!-- Time Entries Table -->
<div class="card">
    <div class="card-header">
        <div class="card-title">Time Entries</div>
    </div>
    @if($timeEntries->count())
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th>User</th>
                    <th>Task</th>
                    <th>Date</th>
                    <th>Duration</th>
                    <th>Billable</th>
                    <th>Amount</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($timeEntries as $entry)
                <tr>
                    <td>{{ $entry->description ?? '—' }}</td>
                    <td>
                        <div style="display:flex; align-items:center; gap:6px;">
                            <img src="{{ $entry->user->avatar_url }}" class="avatar" style="width:24px; height:24px;">
                            {{ $entry->user->name }}
                        </div>
                    </td>
                    <td>{{ $entry->task ? $entry->task->title : '—' }}</td>
                    <td style="white-space:nowrap;">{{ $entry->started_at->format('M j, Y') }}</td>
                    <td style="font-weight:500; white-space:nowrap;">{{ $entry->duration_formatted }}</td>
                    <td>
                        @if($entry->is_billable)
                        <span class="badge badge-success">Billable</span>
                        @else
                        <span class="badge badge-secondary">Non-billable</span>
                        @endif
                    </td>
                    <td>${{ number_format($entry->billable_amount, 2) }}</td>
                    <td>
                        <form action="{{ route('projects.time.destroy', [$project, $entry]) }}" method="POST"
                              onsubmit="return confirm('Delete this entry?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline btn-icon btn-sm" style="color:var(--danger);">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="padding:16px;">{{ $timeEntries->links() }}</div>
    @else
    <div class="empty-state">
        <div class="empty-icon"><i class="fas fa-clock"></i></div>
        <div class="empty-title">No time entries yet</div>
        <div class="empty-text">Start logging time to track project hours</div>
        <button class="btn btn-primary" onclick="document.getElementById('add-time-modal').style.display='flex'">
            Log First Entry
        </button>
    </div>
    @endif
</div>

<!-- Add Time Modal -->
<div id="add-time-modal" class="modal-overlay" style="display:none;" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3 class="modal-title">Log Time</h3>
            <button class="modal-close" onclick="document.getElementById('add-time-modal').style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('projects.time.store', $project) }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="What did you work on?"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Task (optional)</label>
                    <select name="task_id" class="form-control">
                        <option value="">No specific task</option>
                        @foreach($tasks as $id => $title)
                        <option value="{{ $id }}">{{ $title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Start Time *</label>
                        <input type="datetime-local" name="started_at" class="form-control" required
                               value="{{ now()->format('Y-m-d\TH:00') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">End Time *</label>
                        <input type="datetime-local" name="ended_at" class="form-control" required
                               value="{{ now()->addHour()->format('Y-m-d\TH:00') }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Hourly Rate ($)</label>
                        <input type="number" name="hourly_rate" class="form-control" min="0" step="0.01" value="0">
                    </div>
                    <div class="form-group" style="display:flex; align-items:center; padding-top:24px;">
                        <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-size:13px; color:var(--gray-700);">
                            <input type="checkbox" name="is_billable" value="1" checked style="width:16px; height:16px;">
                            Billable
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="document.getElementById('add-time-modal').style.display='none'" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary">Log Time</button>
            </div>
        </form>
    </div>
</div>
@endsection
