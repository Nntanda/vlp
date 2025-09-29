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
  <!-- Download button for attached file -->
  <div class="mt-3">
    <a class="btn btn-success" href="{{ route('best-practices.download', $bp->id) }}">Download File</a>
  </div>
</div>
@endsection
