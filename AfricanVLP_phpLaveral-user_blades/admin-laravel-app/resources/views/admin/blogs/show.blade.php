@extends('layouts.app')

@section('title', $blog->title)
@section('page_title', 'Blog Details')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <!-- Header Section -->
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h1 class="h2 mb-2">{{ $blog->title }}</h1>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                            <span class="badge bg-{{ $statusColors[$blog->status] ?? 'secondary' }}">
                                {{ ucfirst($blog->status) }}
                            </span>
                            @if($blog->featured)
                            <span class="badge bg-warning">
                                <i class="fas fa-star me-1"></i>Featured
                            </span>
                            @endif
                            @if($blog->language)
                            <span class="badge bg-info">
                                {{ strtoupper($blog->language) }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('admin.blogs.ui.edit', $blog) }}" class="btn btn-primary">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Back
                        </a>
                    </div>
                </div>

                <!-- Meta Information -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-user text-muted me-2"></i>
                            <div>
                                <small class="text-muted">Author</small>
                                <div class="fw-semibold">{{ $blog->author->name ?? '—' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-building text-muted me-2"></i>
                            <div>
                                <small class="text-muted">Organization</small>
                                <div class="fw-semibold">{{ $blog->organization->name ?? '—' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-folder text-muted me-2"></i>
                            <div>
                                <small class="text-muted">Category</small>
                                <div class="fw-semibold">{{ $blog->category->name ?? '—' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-calendar text-muted me-2"></i>
                            <div>
                                <small class="text-muted">Published</small>
                                <div class="fw-semibold">{{ $blog->created_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Featured Image -->
                @if($blog->featured_image)
                <div class="mb-4">
                    <img src="{{ $blog->featured_image }}" alt="{{ $blog->title }}" 
                         class="img-fluid rounded" style="max-height: 400px; width: 100%; object-fit: cover;">
                </div>
                @endif

                <!-- Content -->
                <div class="blog-content">
                    <h4 class="mb-3">Content</h4>
                    <div class="border-start border-3 border-primary ps-3">
                        {!! $blog->content !!}
                    </div>
                </div>

                <!-- Excerpt -->
                @if($blog->excerpt)
                <div class="mt-4">
                    <h5>Excerpt</h5>
                    <p class="text-muted">{{ $blog->excerpt }}</p>
                </div>
                @endif

                <!-- Tags -->
                @if($blog->tags && count($blog->tags) > 0)
                <div class="mt-4">
                    <h6>Tags</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($blog->tags as $tag)
                        <span class="badge bg-light text-dark border">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Statistics Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Statistics</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="h5 mb-1">{{ $blog->views_count ?? 0 }}</div>
                        <small class="text-muted">Views</small>
                    </div>
                    <div class="col-4">
                        <div class="h5 mb-1">{{ $blog->likes_count ?? 0 }}</div>
                        <small class="text-muted">Likes</small>
                    </div>
                    <div class="col-4">
                        <div class="h5 mb-1">{{ $blog->comments_count ?? 0 }}</div>
                        <small class="text-muted">Comments</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Additional Information</h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <small class="text-muted">SEO Title</small>
                    <div class="fw-semibold">{{ $blog->seo_title ?? '—' }}</div>
                </div>
                <div class="mb-2">
                    <small class="text-muted">Meta Description</small>
                    <div class="text-muted">{{ $blog->meta_description ?? '—' }}</div>
                </div>
                <div class="mb-2">
                    <small class="text-muted">Slug</small>
                    <div class="text-muted">{{ $blog->slug }}</div>
                </div>
                <div class="mb-2">
                    <small class="text-muted">Last Updated</small>
                    <div class="text-muted">{{ $blog->updated_at->format('M d, Y H:i') }}</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if($blog->status === 'draft')
                    <button class="btn btn-success btn-sm">
                        <i class="fas fa-check me-1"></i>Publish
                    </button>
                    @endif
                    @if($blog->status === 'published')
                    <button class="btn btn-warning btn-sm">
                        <i class="fas fa-ban me-1"></i>Unpublish
                    </button>
                    @endif
                    <button class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-trash me-1"></i>Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.blog-content {
    line-height: 1.8;
}

.blog-content h1,
.blog-content h2,
.blog-content h3,
.blog-content h4,
.blog-content h5,
.blog-content h6 {
    margin-top: 1.5rem;
    margin-bottom: 1rem;
}

.blog-content p {
    margin-bottom: 1rem;
}

.blog-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1rem 0;
}
</style>

@php
$statusColors = [
    'published' => 'success',
    'draft' => 'secondary',
    'archived' => 'danger'
];
@endphp

@endsection