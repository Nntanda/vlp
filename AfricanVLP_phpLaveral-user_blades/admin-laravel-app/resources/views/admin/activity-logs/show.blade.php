@extends('admin.layouts.app')

@section('title', 'Activity Log #'.$activityLog->id)

@section('content')
<div class="space-y-6">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('activity-logs.index') }}" class="btn btn-link">&larr; Back to Activity Logs</a>
    <span class="badge bg-secondary text-capitalize">{{ $activityLog->action }}</span>
  </div>

  <div class="card">
    <div class="card-header">Details</div>
    <div class="card-body">
      <div class="row mb-3">
        <div class="col-md-4">
          <div class="text-muted small">Date/Time</div>
          <div>{{ $activityLog->created_at->format('Y-m-d H:i:s') }}</div>
        </div>
        <div class="col-md-4">
          <div class="text-muted small">User</div>
          <div>{{ $activityLog->user->name ?? $activityLog->user->email ?? 'System' }}</div>
        </div>
        <div class="col-md-4">
          <div class="text-muted small">IP Address</div>
          <div>{{ $activityLog->ip_address ?? '—' }}</div>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <div class="text-muted small">Action</div>
          <div class="text-capitalize">{{ $activityLog->action }}</div>
        </div>
        <div class="col-md-6">
          <div class="text-muted small">Subject</div>
          <div>
            {{ $activityLog->subject_type ? class_basename($activityLog->subject_type) : '—' }}
            @if($activityLog->subject_id)
              #{{ $activityLog->subject_id }}
            @endif
          </div>
        </div>
      </div>

      <div class="mb-3">
        <div class="text-muted small">Description</div>
        <div>{{ $activityLog->full_description }}</div>
      </div>

      <div class="mb-3">
        <div class="text-muted small">User Agent</div>
        <div class="small">{{ $activityLog->user_agent ?? '—' }}</div>
      </div>

      <div>
        <div class="text-muted small mb-2">Properties</div>
        @if(!empty($activityLog->properties))
          <pre class="bg-light p-3 rounded small mb-0">{{ json_encode($activityLog->properties, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
        @else
          <div class="text-muted">No additional data</div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
