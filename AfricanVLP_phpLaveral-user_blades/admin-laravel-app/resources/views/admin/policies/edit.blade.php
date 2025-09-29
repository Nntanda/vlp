@extends('layouts.app')
@section('title','Edit Policy')
@section('content')
<div class="container py-4">
  <h1 class="h3 mb-3">Edit Policy</h1>
  <form method="POST" action="#" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
      <label for="title" class="form-label">Title</label>
      <input type="text" class="form-control" id="title" name="title" value="{{ $policy->title }}">
    </div>
    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea class="form-control" id="description" name="description">{{ $policy->description }}</textarea>
    </div>
    <div class="mb-3">
      <label for="organization_id" class="form-label">Organization</label>
      <select class="form-select" id="organization_id" name="organization_id">
        @foreach($organizations as $org)
          <option value="{{ $org->id }}" @selected($policy->organization_id == $org->id)>{{ $org->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label for="status" class="form-label">Status</label>
      <select class="form-select" id="status" name="status">
        <option value="active" {{ $policy->status == 'active' ? 'selected' : '' }}>Active</option>
        <option value="inactive" {{ $policy->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
      </select>
    </div>
    <div class="mb-3">
      <label for="author" class="form-label">Author</label>
      <input type="text" class="form-control" id="author" name="author" value="{{ $policy->author }}">
    </div>
    <div class="mb-3">
      <label for="published_date" class="form-label">Published Date</label>
      <input type="date" class="form-control" id="published_date" name="published_date" value="{{ $policy->published_date ? $policy->published_date->format('Y-m-d') : '' }}">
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
