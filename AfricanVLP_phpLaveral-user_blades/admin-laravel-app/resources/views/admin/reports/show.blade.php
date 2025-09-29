@extends('layouts.app')
@section('title','Report Details')
@section('content')
<div class="container py-4">
  <h1 class="h3 mb-3">{{ $report->title }}</h1>
  <p><strong>Description:</strong> {{ $report->description }}</p>
  <p><strong>Organization:</strong> {{ $report->organization?->name ?? '—' }}</p>
  <p><strong>Status:</strong> {{ $report->status }}</p>
  <p><strong>Author:</strong> {{ $report->author }}</p>
  <p><strong>Published Date:</strong> {{ $report->published_date }}</p>
  <!-- File upload form -->
  <form action="{{ route('reports.upload') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="report_id" value="{{ $report->id }}">
    <div class="mb-3">
      <label for="file" class="form-label">Upload File</label>
      <input type="file" name="file" id="file" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Upload</button>
  </form>
</div>
@endsection
