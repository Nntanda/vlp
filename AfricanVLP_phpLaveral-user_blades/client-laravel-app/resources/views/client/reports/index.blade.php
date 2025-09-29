@extends('layouts.app')
@section('title','Reports')
@section('content')
<div class="container py-4">
  <div class="row">
    <div class="col-lg-8">
      <h1 class="h3 mb-3">Reports</h1>
      @forelse($reports as $report)
        <div class="card mb-3">
          <div class="card-body d-flex flex-column">
            <h2 class="h5 mb-1">{{ $report->title }}</h2>
            <p class="mb-0">{{ Str::limit($report->description, 180) }}</p>
            <p class="text-muted small mb-2">Organization: {{ $report->organization?->name ?? '—' }}</p>
            <div class="mt-2">
              <a class="btn btn-sm btn-outline-success" href="{{ route('reports.download', $report->id) }}">Download</a>
            </div>
          </div>
        </div>
      @empty
        <div class="alert alert-info">No reports found.</div>
      @endforelse
      <div class="mt-3">{{ $reports->links() }}</div>
    </div>
  </div>
</div>
@endsection
