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
  <!-- Download button for attached file -->
  <div class="mt-3">
    <a class="btn btn-success" href="{{ route('reports.download', $report->id) }}">Download File</a>
  </div>
</div>
@endsection
