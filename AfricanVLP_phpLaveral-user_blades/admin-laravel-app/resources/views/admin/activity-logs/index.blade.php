@extends('admin.layouts.app')

@section('title', 'Activity Logs')

@section('content')
<div class="space-y-6">
  <div class="d-flex justify-content-between align-items-center">
    <div>
      <h2 class="h4 mb-0">Activity Logs</h2>
      <small class="text-muted">Filter and review audit trail across the system</small>
    </div>
    <div>
      <a class="btn btn-outline-secondary" href="{{ route('activity-logs.export', request()->query()) }}">Export CSV</a>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <form method="GET" class="row g-3">
        <div class="col-md-3">
          <label class="form-label">User</label>
          <select name="user_id" class="form-select">
            <option value="">All Users</option>
            @foreach($users as $user)
              <option value="{{ $user->id }}" {{ (string)request('user_id') === (string)$user->id ? 'selected' : '' }}>
                {{ $user->name ?? $user->email }} ({{ $user->email }})
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Action</label>
          <select name="action" class="form-select">
            <option value="">All Actions</option>
            @foreach($actions as $action)
              <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>{{ ucfirst($action) }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Subject Type</label>
          <select name="subject_type" class="form-select">
            <option value="">All Types</option>
            @foreach($subjectTypes as $type)
              <option value="{{ $type['value'] }}" {{ request('subject_type') === $type['value'] ? 'selected' : '' }}>
                {{ $type['label'] }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Start</label>
          <input type="date" class="form-control" name="start_date" value="{{ $filters['start_date'] ?? '' }}" />
        </div>
        <div class="col-md-2">
          <label class="form-label">End</label>
          <input type="date" class="form-control" name="end_date" value="{{ $filters['end_date'] ?? '' }}" />
        </div>
        <div class="col-12 d-flex gap-2">
          <button class="btn btn-primary">Filter</button>
          <a class="btn btn-outline-secondary" href="{{ route('activity-logs.index') }}">Clear</a>
        </div>
      </form>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-lg-8">
      <div class="card">
        <div class="table-responsive">
          <table class="table table-striped mb-0">
            <thead>
              <tr>
                <th>Date/Time</th>
                <th>User</th>
                <th>Action</th>
                <th>Description</th>
                <th>Subject</th>
                <th>IP</th>
              </tr>
            </thead>
            <tbody>
              @forelse($activityLogs as $log)
              <tr>
                <td>{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                <td>{{ $log->user->name ?? $log->user->email ?? 'System' }}</td>
                <td><span class="badge bg-secondary text-capitalize">{{ $log->action }}</span></td>
                <td>
                  <a href="{{ route('activity-logs.show', $log) }}" class="text-decoration-none">{{ $log->description }}</a>
                </td>
                <td>{{ $log->subject_type ? class_basename($log->subject_type) : '—' }} {{ $log->subject_id ?? '' }}</td>
                <td>{{ $log->ip_address ?? '—' }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-4">No activity found.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        @if($activityLogs->hasPages())
          <div class="card-footer">
            {{ $activityLogs->withQueryString()->links() }}
          </div>
        @endif
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card">
        <div class="card-header">Summary</div>
        <div class="card-body">
          <ul class="list-unstyled mb-0">
            <li><strong>Total activities:</strong> {{ $stats['total_activities'] }}</li>
            <li><strong>Unique users:</strong> {{ $stats['unique_users'] }}</li>
          </ul>
          <hr/>
          <h6>Actions breakdown</h6>
          <ul class="list-unstyled">
            @foreach($stats['actions_breakdown'] as $action => $count)
              <li><span class="badge bg-light text-dark text-capitalize">{{ $action }}</span> — {{ $count }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
