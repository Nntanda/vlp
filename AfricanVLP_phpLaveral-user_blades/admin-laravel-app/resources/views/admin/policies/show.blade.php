@extends('layouts.app')
@section('title','Policy Details')
@section('content')
<div class="container py-4">
  <h1 class="h3 mb-3">{{ $policy->title }}</h1>
  <p><strong>Description:</strong> {{ $policy->description }}</p>
  <p><strong>Organization:</strong> {{ $policy->organization?->name ?? '—' }}</p>
  <p><strong>Status:</strong> {{ $policy->status }}</p>
  <p><strong>Author:</strong> {{ $policy->author }}</p>
  <p><strong>Published Date:</strong> {{ $policy->published_date }}</p>
  <!-- File upload form -->
  <form action="{{ route('policies.upload') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="policy_id" value="{{ $policy->id }}">
    <div class="mb-3">
      <label for="file" class="form-label">Upload File</label>
      <input type="file" name="file" id="file" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Upload</button>
  </form>
</div>
@endsection
