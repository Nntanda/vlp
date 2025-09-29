@extends('layouts.app')
@section('title','Best Practice Details')
@section('content')
<div class="container py-4">
  <h1 class="h3 mb-3">{{ $bp->title }}</h1>
  <p><strong>Description:</strong> {{ $bp->description }}</p>
  <p><strong>Organization:</strong> {{ $bp->organization?->name ?? '—' }}</p>
  <p><strong>Status:</strong> {{ $bp->status }}</p>
  <p><strong>Author:</strong> {{ $bp->author }}</p>
  <p><strong>Published Date:</strong> {{ $bp->published_date }}</p>
  <!-- File upload form -->
  <form action="{{ route('best-practices.upload') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="best_practice_id" value="{{ $bp->id }}">
    <div class="mb-3">
      <label for="file" class="form-label">Upload File</label>
      <input type="file" name="file" id="file" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Upload</button>
  </form>
</div>
@endsection
