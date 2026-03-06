@extends('layouts.app')
@section('title', 'Budget - ' . $project->name)
@section('breadcrumb')
    <a href="{{ route('projects.index') }}">Projects</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <a href="{{ route('projects.show', $project) }}">{{ Str::limit($project->name, 20) }}</a>
    <i class="fas fa-chevron-right" style="font-size:10px;"></i>
    <span class="current">Budget</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Budget Management</h1>
        <p class="page-subtitle">{{ $project->name }}</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('add-budget-modal').style.display='flex'">
        <i class="fas fa-plus"></i> Add Budget Item
    </button>
</div>

<div class="tabs">
    <a href="{{ route('projects.show', $project) }}" class="tab"><i class="fas fa-chart-bar"></i> Overview</a>
    <a href="{{ route('projects.tasks.index', $project) }}" class="tab"><i class="fas fa-tasks"></i> Tasks</a>
    <a href="{{ route('projects.time.index', $project) }}" class="tab"><i class="fas fa-clock"></i> Time</a>
    <a href="{{ route('projects.meetings.index', $project) }}" class="tab"><i class="fas fa-video"></i> Meetings</a>
    <a href="{{ route('projects.calls.index', $project) }}" class="tab"><i class="fas fa-phone"></i> Calls</a>
    <a href="{{ route('projects.documents.index', $project) }}" class="tab"><i class="fas fa-file-alt"></i> Docs</a>
    <a href="{{ route('projects.budget.index', $project) }}" class="tab active"><i class="fas fa-dollar-sign"></i> Budget</a>
</div>

<!-- Budget Overview -->
<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px;">
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-wallet"></i></div>
        <div>
            <div class="stat-value">${{ number_format($stats['total_budget'], 0) }}</div>
            <div class="stat-label">Total Budget</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-arrow-up"></i></div>
        <div>
            <div class="stat-value">${{ number_format($stats['total_expenses'], 0) }}</div>
            <div class="stat-label">Total Expenses</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-arrow-down"></i></div>
        <div>
            <div class="stat-value">${{ number_format($stats['total_income'], 0) }}</div>
            <div class="stat-label">Total Income</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon {{ $stats['remaining'] >= 0 ? 'green' : 'red' }}">
            <i class="fas fa-balance-scale"></i>
        </div>
        <div>
            <div class="stat-value" style="{{ $stats['remaining'] < 0 ? 'color:var(--danger)' : '' }}">
                ${{ number_format(abs($stats['remaining']), 0) }}
            </div>
            <div class="stat-label">{{ $stats['remaining'] >= 0 ? 'Remaining' : 'Over Budget' }}</div>
        </div>
    </div>
</div>

@if($stats['total_budget'] > 0)
<div class="card" style="margin-bottom:20px;">
    <div class="card-body">
        <div style="display:flex; justify-content:space-between; margin-bottom:8px; font-size:13px;">
            <span style="font-weight:600;">Budget Utilization</span>
            <span style="color:{{ $stats['usage_percent'] >= 90 ? 'var(--danger)' : 'var(--gray-600)' }};">
                {{ $stats['usage_percent'] }}%
            </span>
        </div>
        <div class="progress" style="height:10px;">
            <div class="progress-bar {{ $stats['usage_percent'] >= 90 ? 'red' : ($stats['usage_percent'] >= 70 ? 'yellow' : 'green') }}"
                 style="width: {{ min(100, $stats['usage_percent']) }}%"></div>
        </div>
        <div style="display:flex; justify-content:space-between; font-size:11px; color:var(--gray-400); margin-top:6px;">
            <span>${{ number_format($stats['total_expenses'], 2) }} spent</span>
            <span>${{ number_format($stats['total_budget'], 2) }} total</span>
        </div>
    </div>
</div>
@endif

<!-- Budget Items Table -->
<div class="card">
    <div class="card-header">
        <div class="card-title">Budget Items</div>
    </div>
    @if($budgetItems->count())
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Estimated</th>
                    <th>Actual</th>
                    <th>Variance</th>
                    <th>Status</th>
                    <th>Vendor</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($budgetItems as $item)
                <tr>
                    <td>
                        <div style="font-weight:500;">{{ $item->name }}</div>
                        @if($item->invoice_number)
                        <div style="font-size:11px; color:var(--gray-400);">#{{ $item->invoice_number }}</div>
                        @endif
                    </td>
                    <td><span class="badge badge-secondary">{{ ucfirst($item->category) }}</span></td>
                    <td>
                        <span class="badge badge-{{ $item->type === 'expense' ? 'danger' : 'success' }}">
                            {{ ucfirst($item->type) }}
                        </span>
                    </td>
                    <td style="white-space:nowrap;">{{ $item->date->format('M j, Y') }}</td>
                    <td style="font-weight:500;">${{ number_format($item->estimated_amount, 2) }}</td>
                    <td style="font-weight:500;">${{ number_format($item->actual_amount, 2) }}</td>
                    <td>
                        @php $var = $item->variance; @endphp
                        <span style="color: {{ $var > 0 ? 'var(--danger)' : ($var < 0 ? 'var(--success)' : 'var(--gray-500)') }}; font-weight:500;">
                            {{ $var >= 0 ? '+' : '' }}${{ number_format($var, 2) }}
                        </span>
                    </td>
                    <td><span class="badge badge-{{ str_replace(['pending','approved','paid','rejected'], ['warning','success','info','danger'], $item->status) }}">
                        {{ ucfirst($item->status) }}
                    </span></td>
                    <td style="font-size:12px; color:var(--gray-600);">{{ $item->vendor ?? '—' }}</td>
                    <td>
                        <form action="{{ route('projects.budget.destroy', [$project, $item]) }}" method="POST"
                              onsubmit="return confirm('Delete this budget item?')">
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
    <div style="padding:16px;">{{ $budgetItems->links() }}</div>
    @else
    <div class="empty-state">
        <div class="empty-icon"><i class="fas fa-coins"></i></div>
        <div class="empty-title">No budget items yet</div>
        <div class="empty-text">Track expenses, income and manage your project budget</div>
        <button class="btn btn-primary" onclick="document.getElementById('add-budget-modal').style.display='flex'">
            Add First Item
        </button>
    </div>
    @endif
</div>

<!-- Add Budget Item Modal -->
<div id="add-budget-modal" class="modal-overlay" style="display:none;" onclick="if(event.target===this)this.style.display='none'">
    <div class="modal" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3 class="modal-title">Add Budget Item</h3>
            <button class="modal-close" onclick="document.getElementById('add-budget-modal').style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('projects.budget.store', $project) }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Developer Contract">
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Optional notes..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-control">
                            <option value="labor">Labor</option>
                            <option value="software">Software</option>
                            <option value="hardware">Hardware</option>
                            <option value="travel">Travel</option>
                            <option value="marketing">Marketing</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-control">
                            <option value="expense">Expense</option>
                            <option value="income">Income</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Estimated ($) *</label>
                        <input type="number" name="estimated_amount" class="form-control" required min="0" step="0.01" placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Actual ($) *</label>
                        <input type="number" name="actual_amount" class="form-control" required min="0" step="0.01" placeholder="0.00">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Date *</label>
                        <input type="date" name="date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="paid">Paid</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Vendor</label>
                        <input type="text" name="vendor" class="form-control" placeholder="Vendor name...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Invoice #</label>
                        <input type="text" name="invoice_number" class="form-control" placeholder="INV-001">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="document.getElementById('add-budget-modal').style.display='none'" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add Item</button>
            </div>
        </form>
    </div>
</div>
@endsection
