@extends('layouts.app')
@section('title', 'Calls - ' . $project->name)
@section('breadcrumb')
    <a href="{{ route('projects.index') }}">Projects</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <a href="{{ route('projects.show', $project) }}">{{ Str::limit($project->name, 20) }}</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <span class="current">Calls</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Project Calls</h1>
        <p class="page-subtitle">{{ $project->name }}</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('add-call-modal').style.display='flex'">
        <i class="fas fa-plus"></i> Log Call
    </button>
</div>

<div class="tabs">
    <a href="{{ route('projects.show', $project) }}" class="tab"><i class="fas fa-chart-bar"></i> Overview</a>
    <a href="{{ route('projects.tasks.index', $project) }}" class="tab"><i class="fas fa-tasks"></i> Tasks</a>
    <a href="{{ route('projects.time.index', $project) }}" class="tab"><i class="fas fa-clock"></i> Time</a>
    <a href="{{ route('projects.meetings.index', $project) }}" class="tab"><i class="fas fa-video"></i> Meetings</a>
    <a href="{{ route('projects.calls.index', $project) }}" class="tab active"><i class="fas fa-phone"></i> Calls</a>
    <a href="{{ route('projects.documents.index', $project) }}" class="tab"><i class="fas fa-file-alt"></i> Docs</a>
    <a href="{{ route('projects.budget.index', $project) }}" class="tab"><i class="fas fa-dollar-sign"></i> Budget</a>
</div>

@if($calls->count())
<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Date & Time</th>
                    <th>Duration</th>
                    <th>Participants</th>
                    <th>Status</th>
                    <th>Notes</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($calls as $call)
                <tr>
                    <td>
                        <div style="font-weight:500;">{{ $call->title }}</div>
                        @if($call->recording_url)
                        <a href="{{ $call->recording_url }}" target="_blank" style="font-size:11px; color:var(--primary);">
                            <i class="fas fa-play-circle"></i> Recording
                        </a>
                        @endif
                    </td>
                    <td><span class="badge badge-secondary">{{ ucfirst($call->type) }}</span></td>
                    <td style="white-space:nowrap;">{{ $call->started_at->format('M j, Y H:i') }}</td>
                    <td>{{ $call->duration_formatted }}</td>
                    <td>
                        <div class="avatar-group">
                            @foreach($call->participants->take(4) as $p)
                            <img src="{{ $p->avatar_url }}" class="avatar" style="width:24px; height:24px;" title="{{ $p->name }}">
                            @endforeach
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-{{ str_replace(['scheduled','completed','missed'], ['info','success','danger'], $call->status) }}">
                            {{ ucfirst($call->status) }}
                        </span>
                    </td>
                    <td style="max-width:200px;">
                        <span style="font-size:12px; color:var(--gray-600);">{{ Str::limit($call->notes, 60) ?? '—' }}</span>
                    </td>
                    <td>
                        <form action="{{ route('projects.calls.destroy', [$project, $call]) }}" method="POST"
                              onsubmit="return confirm('Delete this call?')">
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
    <div style="padding:16px;">{{ $calls->links() }}</div>
</div>
@else
<div class="card">
    <div class="empty-state">
        <div class="empty-icon"><i class="fas fa-phone-slash"></i></div>
        <div class="empty-title">No calls logged</div>
        <div class="empty-text">Log calls to keep track of project communications</div>
        <button class="btn btn-primary" onclick="document.getElementById('add-call-modal').style.display='flex'">
            Log First Call
        </button>
    </div>
</div>
@endif

<!-- Add Call Modal -->
<div id="add-call-modal" class="modal-overlay" style="display:none;" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3 class="modal-title">Log Call</h3>
            <button class="modal-close" onclick="document.getElementById('add-call-modal').style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('projects.calls.store', $project) }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" required placeholder="Call title / subject...">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Date & Time *</label>
                        <input type="datetime-local" name="started_at" class="form-control" required
                               value="{{ now()->format('Y-m-d\TH:i') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Duration (minutes)</label>
                        <input type="number" name="duration_minutes" class="form-control" value="30" min="0">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-control">
                            <option value="internal">Internal</option>
                            <option value="client">Client</option>
                            <option value="vendor">Vendor</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="completed">Completed</option>
                            <option value="scheduled">Scheduled</option>
                            <option value="missed">Missed</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Call summary, decisions made..."></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Recording URL</label>
                    <input type="url" name="recording_url" class="form-control" placeholder="https://...">
                </div>
                <div class="form-group">
                    <label class="form-label">Participants</label>
                    <div style="border:1px solid var(--gray-300); border-radius: var(--border-radius-sm); max-height: 150px; overflow-y:auto; padding: 8px;">
                        @foreach($users as $user)
                        <label style="display:flex; align-items:center; gap:8px; padding:5px 8px; cursor:pointer; border-radius:6px;">
                            <input type="checkbox" name="participants[]" value="{{ $user->id }}">
                            <img src="{{ $user->avatar_url }}" class="avatar" style="width:22px; height:22px;">
                            <span style="font-size:13px;">{{ $user->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="document.getElementById('add-call-modal').style.display='none'" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-phone"></i> Log Call</button>
            </div>
        </form>
    </div>
</div>
@endsection
