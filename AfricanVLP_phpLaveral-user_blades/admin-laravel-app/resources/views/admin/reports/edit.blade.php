@extends('layouts.app')
@section('title','Edit Report')
@section('content')
<div class="container py-4">
  <h1 class="h3 mb-3">Edit Report</h1>
  <form method="POST" action="#" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
      <label for="title" class="form-label">Title</label>
      <input type="text" class="form-control" id="title" name="title" value="{{ $report->title }}">
    </div>
    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea class="form-control" id="description" name="description">{{ $report->description }}</textarea>
    </div>
    <div class="mb-3">
      <label for="organization_id" class="form-label">Organization</label>
      <select class="form-select" id="organization_id" name="organization_id">
        @foreach($organizations as $org)
          <option value="{{ $org->id }}" @selected($report->organization_id == $org->id)>{{ $org->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label for="status" class="form-label">Status</label>
      <select class="form-select" id="status" name="status">
        <option value="active" {{ $report->status == 'active' ? 'selected' : '' }}>Active</option>
        <option value="inactive" {{ $report->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
      </select>
    </div>
    <div class="mb-3">
      <label for="author" class="form-label">Author</label>
      <input type="text" class="form-control" id="author" name="author" value="{{ $report->author }}">
    </div>
    <div class="mb-3">
      <label for="published_date" class="form-label">Published Date</label>
      <input type="date" class="form-control" id="published_date" name="published_date" value="{{ $report->published_date ? $report->published_date->format('Y-m-d') : '' }}">
    </div>
    <!-- Remove content field, replace with file upload -->
    <div class="mb-3">
      <label for="file" class="form-label">Upload File</label>
      <input type="file" name="file" id="file" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Save Changes</button>
  </form>
</div>
@endsection
