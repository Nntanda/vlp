@extends('layouts.app')

@section('title', 'Edit Blog')
@section('page_title', 'Edit Blog')

@section('content')
  <div class="card">
    <div class="card-body">
      <form method="post" action="{{ route('admin.blogs.ui.update', $blog) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <!-- General error message -->
        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        
        <div class="row g-3">
          <div class="col-md-8">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $blog->title) }}" required>
            @error('title')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror">
              @foreach(['draft','published','archived'] as $s)
                <option value="{{ $s }}" @selected(old('status', $blog->status)==$s)>{{ ucfirst($s) }}</option>
              @endforeach
            </select>
            @error('status')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-6">
            <label class="form-label">Author</label>
            <select name="author_id" class="form-select @error('author_id') is-invalid @enderror">
              <option value="">Select author</option>
              @foreach(($authors ?? []) as $a)
                <option value="{{ $a->id }}" @selected(old('author_id', $blog->author_id)==$a->id)>{{ $a->name }}</option>
              @endforeach
            </select>
            @error('author_id')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-6">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
              <option value="">Select category</option>
              @foreach(($categories ?? []) as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $blog->category_id)==$c->id)>{{ $c->name }}</option>
              @endforeach
            </select>
            @error('category_id')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-12">
            <label class="form-label">Excerpt</label>
            <textarea name="excerpt" class="form-control @error('excerpt') is-invalid @enderror" rows="3">{{ old('excerpt', $blog->excerpt) }}</textarea>
            @error('excerpt')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-12">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="8">{{ old('content', $blog->content) }}</textarea>
            @error('content')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-6">
            <label class="form-label">Featured Image</label>
            <input type="file" name="featured_image" class="form-control @error('featured_image') is-invalid @enderror">
            @if($blog->featured_image)
              <div class="mt-2">
                <img src="{{ $blog->featured_image }}" alt="Current featured image" class="img-thumbnail" style="max-height: 150px;">
                <p class="text-muted small mt-1">Current image</p>
              </div>
            @endif
            @error('featured_image')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-6">
            <label class="form-label">Published At</label>
            <input type="datetime-local" name="published_at" class="form-control @error('published_at') is-invalid @enderror" value="{{ old('published_at', $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : '') }}">
            @error('published_at')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-6">
            <label class="form-label">Meta Title</label>
            <input type="text" name="meta_title" class="form-control @error('meta_title') is-invalid @enderror" value="{{ old('meta_title', $blog->meta_title) }}">
            @error('meta_title')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-6">
            <label class="form-label">Meta Description</label>
            <textarea name="meta_description" class="form-control @error('meta_description') is-invalid @enderror" rows="2">{{ old('meta_description', $blog->meta_description) }}</textarea>
            @error('meta_description')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-6">
            <label class="form-label">Tags (comma separated)</label>
            <input type="text" name="tags" class="form-control @error('tags') is-invalid @enderror" value="{{ old('tags', $blog->tags) }}">
            @error('tags')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-6">
            <label class="form-label">Language</label>
            <input type="text" name="language" class="form-control @error('language') is-invalid @enderror" value="{{ old('language', $blog->language ?? 'en') }}">
            @error('language')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="col-md-6">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="featured" value="1" id="featured" @checked(old('featured', $blog->featured))>
              <label class="form-check-label" for="featured">
                Featured Post
              </label>
            </div>
          </div>
        </div>
        
        <div class="mt-3 d-flex gap-2">
          <button type="submit" class="btn btn-primary">Update</button>
          <a href="{{ route('admin.blogs.ui.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>

  <style>
    .invalid-feedback {
      display: block;
      color: #dc3545;
      font-size: 0.875em;
      margin-top: 0.25rem;
    }
    .is-invalid {
      border-color: #dc3545;
    }
  </style>
@endsection