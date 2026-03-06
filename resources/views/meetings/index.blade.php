@extends('layouts.app')
@section('title', 'Meetings - ' . $project->name)
@section('breadcrumb')
    <a href="{{ route('projects.index') }}">Projects</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <a href="{{ route('projects.show', $project) }}">{{ Str::limit($project->name, 20) }}</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <span class="current">Meetings</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Meetings</h1>
        <p class="page-subtitle">{{ $project->name }}</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('add-meeting-modal').style.display='flex'">
        <i class="fas fa-plus"></i> Schedule Meeting
    </button>
</div>

<div class="tabs">
    <a href="{{ route('projects.show', $project) }}" class="tab"><i class="fas fa-chart-bar"></i> Overview</a>
    <a href="{{ route('projects.tasks.index', $project) }}" class="tab"><i class="fas fa-tasks"></i> Tasks</a>
    <a href="{{ route('projects.time.index', $project) }}" class="tab"><i class="fas fa-clock"></i> Time</a>
    <a href="{{ route('projects.meetings.index', $project) }}" class="tab active"><i class="fas fa-video"></i> Meetings</a>
    <a href="{{ route('projects.calls.index', $project) }}" class="tab"><i class="fas fa-phone"></i> Calls</a>
    <a href="{{ route('projects.documents.index', $project) }}" class="tab"><i class="fas fa-file-alt"></i> Docs</a>
    <a href="{{ route('projects.budget.index', $project) }}" class="tab"><i class="fas fa-dollar-sign"></i> Budget</a>
</div>

@if($meetings->count())
<div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px;">
    @foreach($meetings as $meeting)
    <div class="card">
        <div class="card-body">
            <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:8px; margin-bottom:10px;">
                <div>
                    <div style="font-size:15px; font-weight:600; color:var(--gray-900); margin-bottom:3px;">{{ $meeting->title }}</div>
                    <div style="font-size:12px; color:var(--gray-500);">
                        <i class="fas fa-calendar" style="margin-right:4px;"></i>
                        {{ $meeting->scheduled_at->format('M j, Y H:i') }}
                    </div>
                </div>
                <span class="badge badge-{{ str_replace(['scheduled','completed','cancelled'], ['info','success','danger'], $meeting->status) }}">
                    {{ ucfirst($meeting->status) }}
                </span>
            </div>

            <div style="display:flex; gap:8px; margin-bottom:10px; flex-wrap:wrap;">
                <span class="badge badge-secondary">{{ ucfirst($meeting->type) }}</span>
                <span style="font-size:12px; color:var(--gray-500);">
                    <i class="fas fa-clock"></i> {{ $meeting->duration_minutes }} min
                </span>
                @if($meeting->location)
                <span style="font-size:12px; color:var(--gray-500);">
                    <i class="fas fa-map-marker-alt"></i> {{ $meeting->location }}
                </span>
                @endif
            </div>

            @if($meeting->meeting_link)
            <a href="{{ $meeting->meeting_link }}" target="_blank" class="btn btn-outline btn-sm" style="margin-bottom:10px;">
                <i class="fas fa-external-link-alt"></i> Join Meeting
            </a>
            @endif

            @if($meeting->description)
            <p style="font-size:12px; color:var(--gray-600); margin-bottom:10px;">{{ Str::limit($meeting->description, 100) }}</p>
            @endif

            @if($meeting->attendees->count())
            <div style="display:flex; align-items:center; gap:4px; margin-bottom:10px;">
                <div class="avatar-group">
                    @foreach($meeting->attendees->take(5) as $attendee)
                    <img src="{{ $attendee->avatar_url }}" class="avatar" style="width:26px; height:26px;" title="{{ $attendee->name }}">
                    @endforeach
                </div>
                @if($meeting->attendees->count() > 5)
                <span style="font-size:11px; color:var(--gray-500);">+{{ $meeting->attendees->count() - 5 }} more</span>
                @endif
            </div>
            @endif

            <div style="display:flex; gap:6px; border-top:1px solid var(--gray-100); padding-top:10px;">
                @if($meeting->status === 'scheduled')
                <form action="{{ route('projects.meetings.update', [$project, $meeting]) }}" method="POST" style="flex:1">
                    @csrf @method('PUT')
                    <input type="hidden" name="title" value="{{ $meeting->title }}">
                    <input type="hidden" name="scheduled_at" value="{{ $meeting->scheduled_at->format('Y-m-d\TH:i') }}">
                    <input type="hidden" name="duration_minutes" value="{{ $meeting->duration_minutes }}">
                    <input type="hidden" name="status" value="completed">
                    <button type="submit" class="btn btn-outline btn-sm" style="width:100%; justify-content:center; color:var(--success);">
                        <i class="fas fa-check"></i> Mark Done
                    </button>
                </form>
                @endif
                <form action="{{ route('projects.meetings.destroy', [$project, $meeting]) }}" method="POST"
                      onsubmit="return confirm('Delete this meeting?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline btn-icon btn-sm" style="color:var(--danger);">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>

            @if($meeting->notes)
            <details style="margin-top:8px;">
                <summary style="font-size:12px; font-weight:600; color:var(--gray-600); cursor:pointer; padding:6px 0;">Meeting Notes</summary>
                <p style="font-size:12px; color:var(--gray-600); padding:8px 0; line-height:1.6;">{{ $meeting->notes }}</p>
            </details>
            @endif
        </div>
    </div>
    @endforeach
</div>
<div style="margin-top:20px;">{{ $meetings->links() }}</div>
@else
<div class="card">
    <div class="empty-state">
        <div class="empty-icon"><i class="fas fa-video"></i></div>
        <div class="empty-title">No meetings scheduled</div>
        <div class="empty-text">Schedule your first meeting to stay aligned with the team</div>
        <button class="btn btn-primary" onclick="document.getElementById('add-meeting-modal').style.display='flex'">
            Schedule Meeting
        </button>
    </div>
</div>
@endif

<!-- Add Meeting Modal -->
<div id="add-meeting-modal" class="modal-overlay" style="display:none;" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3 class="modal-title">Schedule Meeting</h3>
            <button class="modal-close" onclick="document.getElementById('add-meeting-modal').style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('projects.meetings.store', $project) }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" required placeholder="Meeting title...">
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Meeting agenda..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Date & Time *</label>
                        <input type="datetime-local" name="scheduled_at" class="form-control" required
                               value="{{ now()->addDay()->format('Y-m-d\T09:00') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Duration (minutes) *</label>
                        <input type="number" name="duration_minutes" class="form-control" required value="60" min="1">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-control">
                            <option value="online">Online</option>
                            <option value="in_person">In Person</option>
                            <option value="hybrid">Hybrid</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" placeholder="Office, Room 2A, etc.">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Meeting Link</label>
                    <input type="url" name="meeting_link" class="form-control" placeholder="https://meet.google.com/...">
                </div>
                <div class="form-group">
                    <label class="form-label">Attendees</label>
                    <div style="border:1px solid var(--gray-300); border-radius: var(--border-radius-sm); max-height: 160px; overflow-y:auto; padding: 8px;">
                        @foreach($users as $user)
                        <label style="display:flex; align-items:center; gap:8px; padding:5px 8px; cursor:pointer; border-radius:6px;">
                            <input type="checkbox" name="attendees[]" value="{{ $user->id }}">
                            <img src="{{ $user->avatar_url }}" class="avatar" style="width:22px; height:22px;">
                            <span style="font-size:13px;">{{ $user->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="document.getElementById('add-meeting-modal').style.display='none'" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-calendar-plus"></i> Schedule</button>
            </div>
        </form>
    </div>
</div>
@endsection
