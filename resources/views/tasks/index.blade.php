@extends('layouts.app')
@section('title', 'Tasks - ' . $project->name)
@section('breadcrumb')
    <a href="{{ route('projects.index') }}">Projects</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <a href="{{ route('projects.show', $project) }}">{{ Str::limit($project->name, 20) }}</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <span class="current">Tasks</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tasks</h1>
        <p class="page-subtitle">{{ $project->name }}</p>
    </div>
    <button class="btn btn-primary" @click="$dispatch('open-task-modal', {})">
        <i class="fas fa-plus"></i> New Task
    </button>
</div>

<!-- Navigation Tabs -->
<div class="tabs">
    <a href="{{ route('projects.show', $project) }}" class="tab"><i class="fas fa-chart-bar"></i> Overview</a>
    <a href="{{ route('projects.tasks.index', $project) }}" class="tab active"><i class="fas fa-tasks"></i> Tasks</a>
    <a href="{{ route('projects.time.index', $project) }}" class="tab"><i class="fas fa-clock"></i> Time</a>
    <a href="{{ route('projects.meetings.index', $project) }}" class="tab"><i class="fas fa-video"></i> Meetings</a>
    <a href="{{ route('projects.calls.index', $project) }}" class="tab"><i class="fas fa-phone"></i> Calls</a>
    <a href="{{ route('projects.documents.index', $project) }}" class="tab"><i class="fas fa-file-alt"></i> Docs</a>
    <a href="{{ route('projects.budget.index', $project) }}" class="tab"><i class="fas fa-dollar-sign"></i> Budget</a>
</div>

<div x-data="taskBoard()" x-init="init()">

<!-- Task Board -->
<div class="task-board">
    @foreach(['todo' => ['label' => 'To Do', 'color' => '#94a3b8'], 'in_progress' => ['label' => 'In Progress', 'color' => '#6366f1'], 'review' => ['label' => 'Review', 'color' => '#f59e0b'], 'done' => ['label' => 'Done', 'color' => '#10b981']] as $status => $cfg)
    <div class="task-column">
        <div class="task-column-header">
            <div style="display:flex; align-items:center; gap:6px;">
                <div style="width:8px; height:8px; border-radius:50%; background:{{ $cfg['color'] }};"></div>
                <span class="column-title">{{ $cfg['label'] }}</span>
            </div>
            <span class="column-count">{{ $tasks->where('status', $status)->count() }}</span>
        </div>

        @foreach($tasks->where('status', $status) as $task)
        <div class="task-card" @click="openTask({{ $task->id }})">
            <!-- Priority indicator -->
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:6px;">
                <span class="badge badge-{{ str_replace(['urgent','high','medium','low'], ['danger','warning','info','secondary'], $task->priority) }}" style="font-size:10px;">
                    {{ ucfirst($task->priority) }}
                </span>
                @if($task->due_date)
                <span style="font-size:11px; color:{{ $task->due_date->isPast() && $task->status !== 'done' ? 'var(--danger)' : 'var(--gray-400)' }}">
                    {{ $task->due_date->format('M j') }}
                </span>
                @endif
            </div>
            <div class="task-title">{{ $task->title }}</div>

            @if($task->description)
            <div style="font-size:12px; color:var(--gray-500); margin-bottom:8px; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                {{ $task->description }}
            </div>
            @endif

            @if($task->subtasks->count())
            <div style="margin-bottom: 8px;">
                <div class="progress">
                    <div class="progress-bar" style="width: {{ $task->progress }}%"></div>
                </div>
                <div style="font-size:11px; color:var(--gray-400); margin-top:3px;">
                    {{ $task->completed_subtasks_count }}/{{ $task->subtasks->count() }} subtasks
                </div>
            </div>
            @endif

            <div class="task-footer">
                @if($task->assignee)
                <img src="{{ $task->assignee->avatar_url }}" class="avatar" style="width:24px; height:24px;" title="{{ $task->assignee->name }}">
                @else
                <span style="font-size:11px; color:var(--gray-400);">Unassigned</span>
                @endif
                @if($task->total_time_minutes > 0)
                <span style="font-size:11px; color:var(--gray-400);">
                    <i class="fas fa-clock"></i> {{ floor($task->total_time_minutes / 60) }}h
                </span>
                @endif
            </div>
        </div>
        @endforeach

        <button class="btn btn-outline btn-sm" style="width:100%; margin-top:4px; justify-content:center;"
                @click="$dispatch('open-task-modal', { status: '{{ $status }}' })">
            <i class="fas fa-plus"></i> Add Task
        </button>
    </div>
    @endforeach
</div>

<!-- Task Detail Modal -->
<div class="modal-overlay" x-show="activeTask !== null" x-cloak @click.self="activeTask = null">
    <div class="modal" style="max-width:680px;" @click.stop>
        <template x-if="activeTask !== null">
            <div>
                <div class="modal-header">
                    <div style="display:flex; align-items:center; gap:10px; flex:1; min-width:0;">
                        <h3 class="modal-title" x-text="activeTask.title"></h3>
                    </div>
                    <button class="modal-close" @click="activeTask = null"><i class="fas fa-times"></i></button>
                </div>
                <div class="modal-body" style="max-height:65vh; overflow-y:auto;">
                    <!-- Task Info -->
                    <div style="display:flex; gap:12px; margin-bottom:16px; flex-wrap:wrap;">
                        <span class="badge" :class="'badge-' + priorityBadge(activeTask.priority)" x-text="ucfirst(activeTask.priority)"></span>
                        <span class="badge" :class="'badge-' + statusBadge(activeTask.status)" x-text="ucfirst(activeTask.status.replace('_', ' '))"></span>
                        <template x-if="activeTask.due_date">
                            <span style="font-size:12px; color:var(--gray-500);">
                                <i class="fas fa-calendar"></i> <span x-text="activeTask.due_date"></span>
                            </span>
                        </template>
                    </div>

                    <template x-if="activeTask.description">
                        <p style="font-size:13px; color:var(--gray-600); margin-bottom:16px; line-height:1.6;" x-text="activeTask.description"></p>
                    </template>

                    <!-- Change Status -->
                    <div style="margin-bottom:16px;">
                        <label style="font-size:12px; font-weight:600; color:var(--gray-600); display:block; margin-bottom:6px;">STATUS</label>
                        <div style="display:flex; gap:6px; flex-wrap:wrap;">
                            @foreach(['todo' => 'To Do', 'in_progress' => 'In Progress', 'review' => 'Review', 'done' => 'Done'] as $s => $l)
                            <button type="button" @click="updateTaskStatus({{ $loop->index }}, '{{ $s }}')"
                                    :style="activeTask.status === '{{ $s }}' ? 'background: var(--primary); color:white; border-color: var(--primary)' : ''"
                                    class="btn btn-outline btn-sm">{{ $l }}</button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Subtasks -->
                    <div style="margin-bottom:16px;">
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                            <label style="font-size:12px; font-weight:600; color:var(--gray-600);">SUBTASKS</label>
                            <button type="button" @click="addingSubtask = !addingSubtask" class="btn btn-outline btn-sm">
                                <i class="fas fa-plus"></i> Add
                            </button>
                        </div>

                        <div x-show="addingSubtask" style="margin-bottom:10px;">
                            <div style="display:flex; gap:8px;">
                                <input type="text" x-model="newSubtask" class="form-control"
                                       placeholder="Subtask title..." @keyup.enter="createSubtask()"
                                       style="flex:1;">
                                <button type="button" @click="createSubtask()" class="btn btn-primary btn-sm">Add</button>
                                <button type="button" @click="addingSubtask = false; newSubtask = ''" class="btn btn-outline btn-sm">Cancel</button>
                            </div>
                        </div>

                        <div x-show="activeTask.subtasks && activeTask.subtasks.length === 0 && !addingSubtask"
                             style="text-align:center; padding:12px; color:var(--gray-400); font-size:13px;">
                            No subtasks yet
                        </div>

                        <template x-for="subtask in (activeTask.subtasks || [])" :key="subtask.id">
                            <div style="display:flex; align-items:center; gap:8px; padding:8px; border-radius:6px; border: 1px solid var(--gray-200); margin-bottom:6px;">
                                <input type="checkbox" :checked="subtask.is_completed"
                                       @change="toggleSubtask(subtask)" style="cursor:pointer; width:16px; height:16px; flex-shrink:0;">
                                <span :style="subtask.is_completed ? 'text-decoration:line-through; color:var(--gray-400)' : 'color:var(--gray-700)'"
                                      style="font-size:13px; flex:1;" x-text="subtask.title"></span>
                                <button type="button" @click="deleteSubtask(subtask)" class="btn btn-outline btn-sm btn-icon" style="color:var(--danger); border-color:transparent;">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" @click="confirmDeleteTask()" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i> Delete Task
                    </button>
                    <button type="button" @click="activeTask = null" class="btn btn-outline">Close</button>
                </div>
            </div>
        </template>
    </div>
</div>

<!-- Create Task Modal -->
<div class="modal-overlay" x-show="showCreateModal" x-cloak @click.self="showCreateModal = false">
    <div class="modal" @click.stop>
        <div class="modal-header">
            <h3 class="modal-title">New Task</h3>
            <button class="modal-close" @click="showCreateModal = false"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('projects.tasks.store', $project) }}" method="POST">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="status" x-model="newTaskStatus">
                <div class="form-group">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" required placeholder="Task title...">
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Describe the task..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control" x-model="newTaskStatus">
                            <option value="todo">To Do</option>
                            <option value="in_progress">In Progress</option>
                            <option value="review">Review</option>
                            <option value="done">Done</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-control">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Assign To</label>
                        <select name="assigned_to" class="form-control">
                            <option value="">Unassigned</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="due_date" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Estimated Hours</label>
                    <input type="number" name="estimated_hours" class="form-control" min="0" placeholder="0">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" @click="showCreateModal = false" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Task</button>
            </div>
        </form>
    </div>
</div>

</div><!-- end x-data -->

@push('scripts')
<script>
const TASKS_DATA = @json($tasks->load('subtasks.assignee'));
const PROJECT_ID = {{ $project->id }};

function taskBoard() {
    return {
        tasks: TASKS_DATA,
        activeTask: null,
        showCreateModal: false,
        newTaskStatus: 'todo',
        addingSubtask: false,
        newSubtask: '',

        init() {
            window.addEventListener('open-task-modal', (e) => {
                this.newTaskStatus = e.detail.status || 'todo';
                this.showCreateModal = true;
            });
        },

        openTask(id) {
            this.activeTask = this.tasks.find(t => t.id === id);
            this.addingSubtask = false;
        },

        ucfirst(str) {
            return str ? str.charAt(0).toUpperCase() + str.slice(1) : '';
        },

        statusBadge(s) {
            const m = { todo: 'secondary', in_progress: 'primary', review: 'warning', done: 'success' };
            return m[s] || 'secondary';
        },

        priorityBadge(p) {
            const m = { low: 'secondary', medium: 'info', high: 'warning', urgent: 'danger' };
            return m[p] || 'secondary';
        },

        async updateTaskStatus(idx, status) {
            if (!this.activeTask) return;
            const taskId = this.activeTask.id;
            const res = await fetch(`/projects/${PROJECT_ID}/tasks/${taskId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({ status })
            });
            if (res.ok) {
                const data = await res.json();
                const i = this.tasks.findIndex(t => t.id === taskId);
                if (i >= 0) { this.tasks[i].status = status; }
                this.activeTask.status = status;
            }
        },

        async createSubtask() {
            if (!this.newSubtask.trim() || !this.activeTask) return;
            const taskId = this.activeTask.id;
            const res = await fetch(`/projects/${PROJECT_ID}/tasks/${taskId}/subtasks`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({ title: this.newSubtask })
            });
            if (res.ok) {
                const data = await res.json();
                if (!this.activeTask.subtasks) this.activeTask.subtasks = [];
                this.activeTask.subtasks.push(data.subtask);
                this.newSubtask = '';
                this.addingSubtask = false;
            }
        },

        async toggleSubtask(subtask) {
            const taskId = this.activeTask.id;
            const res = await fetch(`/projects/${PROJECT_ID}/tasks/${taskId}/subtasks/${subtask.id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({ is_completed: !subtask.is_completed })
            });
            if (res.ok) {
                subtask.is_completed = !subtask.is_completed;
            }
        },

        async deleteSubtask(subtask) {
            if (!confirm('Delete this subtask?')) return;
            const taskId = this.activeTask.id;
            const res = await fetch(`/projects/${PROJECT_ID}/tasks/${taskId}/subtasks/${subtask.id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                }
            });
            if (res.ok) {
                this.activeTask.subtasks = this.activeTask.subtasks.filter(s => s.id !== subtask.id);
            }
        },

        async confirmDeleteTask() {
            if (!confirm('Delete this task?')) return;
            const taskId = this.activeTask.id;
            const res = await fetch(`/projects/${PROJECT_ID}/tasks/${taskId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                }
            });
            if (res.ok) {
                this.tasks = this.tasks.filter(t => t.id !== taskId);
                this.activeTask = null;
            }
        }
    };
}
</script>
@endpush
@endsection
