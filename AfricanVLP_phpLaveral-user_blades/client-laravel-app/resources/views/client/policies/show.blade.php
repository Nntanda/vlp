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
  <!-- Download button for attached file -->
  <div class="mt-3">
    <a class="btn btn-success" href="{{ route('policies.download', $policy->id) }}">Download File</a>
  </div>
</div>
@endsection
