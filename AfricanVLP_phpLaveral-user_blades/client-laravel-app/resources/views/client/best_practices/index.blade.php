@extends('layouts.app')
@section('title','Best Practices')
@section('content')
<div class="container py-4">
  <div class="row">
    <div class="col-lg-8">
      <h1 class="h3 mb-3">Best Practices</h1>
      @forelse($bestPractices as $bp)
        <div class="card mb-3">
          <div class="card-body d-flex flex-column">
            <h2 class="h5 mb-1">{{ $bp->title }}</h2>
            <p class="mb-0">{{ Str::limit($bp->description, 180) }}</p>
            <p class="text-muted small mb-2">Organization: {{ $bp->organization?->name ?? '—' }}</p>
            <div class="mt-2">
              <a class="btn btn-sm btn-outline-success" href="{{ route('best-practices.download', $bp->id) }}">Download</a>
            </div>
          </div>
        </div>
      @empty
        <div class="alert alert-info">No best practices found.</div>
      @endforelse
      <div class="mt-3">{{ $bestPractices->links() }}</div>
    </div>
  </div>
</div>
@endsection
