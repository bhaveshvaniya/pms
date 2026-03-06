@extends('layouts.app')
@section('title', 'Documents - ' . $project->name)
@section('breadcrumb')
    <a href="{{ route('projects.index') }}">Projects</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <a href="{{ route('projects.show', $project) }}">{{ Str::limit($project->name, 20) }}</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <span class="current">Documents</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Documents</h1>
        <p class="page-subtitle">{{ $project->name }}</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('upload-doc-modal').style.display='flex'">
        <i class="fas fa-upload"></i> Upload Document
    </button>
</div>

<div class="tabs">
    <a href="{{ route('projects.show', $project) }}" class="tab"><i class="fas fa-chart-bar"></i> Overview</a>
    <a href="{{ route('projects.tasks.index', $project) }}" class="tab"><i class="fas fa-tasks"></i> Tasks</a>
    <a href="{{ route('projects.time.index', $project) }}" class="tab"><i class="fas fa-clock"></i> Time</a>
    <a href="{{ route('projects.meetings.index', $project) }}" class="tab"><i class="fas fa-video"></i> Meetings</a>
    <a href="{{ route('projects.calls.index', $project) }}" class="tab"><i class="fas fa-phone"></i> Calls</a>
    <a href="{{ route('projects.documents.index', $project) }}" class="tab active"><i class="fas fa-file-alt"></i> Docs</a>
    <a href="{{ route('projects.budget.index', $project) }}" class="tab"><i class="fas fa-dollar-sign"></i> Budget</a>
</div>

<!-- Category Stats -->
<div style="display:flex; gap:8px; margin-bottom:16px; flex-wrap:wrap;">
    @foreach($categories as $cat => $count)
    <div style="background:white; border:1px solid var(--gray-200); border-radius:8px; padding:8px 14px; display:flex; align-items:center; gap:6px;">
        <span style="font-size:12px; font-weight:600; color:var(--gray-700);">{{ ucfirst($cat) }}</span>
        <span class="badge badge-secondary">{{ $count }}</span>
    </div>
    @endforeach
</div>

@if($documents->count())
<div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 14px;">
    @foreach($documents as $doc)
    <div class="card" style="padding:0; overflow:hidden;">
        <div style="padding:16px; display:flex; align-items:flex-start; gap:12px;">
            <div style="font-size:28px; flex-shrink:0; line-height:1;">{{ $doc->file_icon }}</div>
            <div style="flex:1; min-width:0;">
                <div style="font-size:14px; font-weight:600; color:var(--gray-900); margin-bottom:2px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                    {{ $doc->title }}
                </div>
                <div style="font-size:11px; color:var(--gray-500); margin-bottom:6px;">{{ $doc->file_name }}</div>
                <div style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
                    <span class="badge badge-secondary" style="font-size:10px;">{{ ucfirst($doc->category) }}</span>
                    <span style="font-size:11px; color:var(--gray-400);">{{ $doc->file_size_formatted }}</span>
                </div>
            </div>
        </div>
        <div style="padding:12px 16px; border-top:1px solid var(--gray-100); display:flex; align-items:center; justify-content:space-between;">
            <div style="display:flex; align-items:center; gap:6px;">
                <img src="{{ $doc->uploader->avatar_url }}" class="avatar" style="width:20px; height:20px;">
                <span style="font-size:11px; color:var(--gray-500);">{{ $doc->uploader->name }}</span>
            </div>
            <div style="display:flex; gap:4px;">
                <a href="{{ route('projects.documents.download', [$project, $doc]) }}"
                   class="btn btn-outline btn-icon btn-sm" title="Download">
                    <i class="fas fa-download"></i>
                </a>
                <form action="{{ route('projects.documents.destroy', [$project, $doc]) }}" method="POST"
                      onsubmit="return confirm('Delete this document?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline btn-icon btn-sm" style="color:var(--danger);" title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        <div style="padding:4px 16px 12px; font-size:11px; color:var(--gray-400);">
            {{ $doc->created_at->format('M j, Y') }}
        </div>
    </div>
    @endforeach
</div>
<div style="margin-top:20px;">{{ $documents->links() }}</div>
@else
<div class="card">
    <div class="empty-state">
        <div class="empty-icon"><i class="fas fa-file-upload"></i></div>
        <div class="empty-title">No documents uploaded</div>
        <div class="empty-text">Upload contracts, reports, designs and other project files</div>
        <button class="btn btn-primary" onclick="document.getElementById('upload-doc-modal').style.display='flex'">
            Upload First Document
        </button>
    </div>
</div>
@endif

<!-- Upload Document Modal -->
<div id="upload-doc-modal" class="modal-overlay" style="display:none;" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3 class="modal-title">Upload Document</h3>
            <button class="modal-close" onclick="document.getElementById('upload-doc-modal').style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('projects.documents.store', $project) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" required placeholder="Document title...">
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Optional description..."></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-control">
                        <option value="general">General</option>
                        <option value="contract">Contract</option>
                        <option value="invoice">Invoice</option>
                        <option value="report">Report</option>
                        <option value="design">Design</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">File * (max 50MB)</label>
                    <input type="file" name="file" class="form-control" required
                           style="padding: 6px; cursor:pointer;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="document.getElementById('upload-doc-modal').style.display='none'" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Upload</button>
            </div>
        </form>
    </div>
</div>
@endsection
