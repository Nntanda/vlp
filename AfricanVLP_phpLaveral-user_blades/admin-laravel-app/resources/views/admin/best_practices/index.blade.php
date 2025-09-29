@extends('layouts.app')
@section('title','Admin Best Practices')
@section('content')
<div class="container py-4">
  <h1 class="h3 mb-3">Best Practices</h1>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Organization</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($bestPractices as $bp)
        <tr>
          <td>{{ $bp->title }}</td>
          <td>{{ Str::limit($bp->description, 80) }}</td>
          <td>{{ $bp->organization?->name ?? '—' }}</td>
          <td>{{ $bp->status }}</td>
          <td>
            <a href="{{ route('best-practices.index', $bp->id) }}" class="btn btn-sm btn-primary">Upload File</a>
            <!-- Removed Edit and Delete buttons -->
          </td>
        </tr>
      @empty
        <tr><td colspan="5">No best practices found.</td></tr>
      @endforelse
    </tbody>
  </table>
  <div>{{ $bestPractices->links() }}</div>
</div>
@endsection
