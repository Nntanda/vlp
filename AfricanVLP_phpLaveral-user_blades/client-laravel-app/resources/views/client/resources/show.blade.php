@extends('layouts.app')

@section('title', $resource->title . ' - AU-VLP')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .font-inter { font-family: 'Inter', sans-serif; }
    
    .section-header {
        background: linear-gradient(135deg, #0F5132 0%, #16a34a 100%);
        padding: 3rem 0;
        margin-bottom: 2rem;
    }
    
    .section-title {
        color: white;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 1rem;
        line-height: 1.2;
    }
    
    .section-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.125rem;
        max-width: 800px;
    }
    
    .resource-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    
    .resource-meta {
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
        padding: 1.5rem;
    }
    
    .resource-content {
        padding: 2rem;
    }
    
    .btn-green {
        background: linear-gradient(135deg, #16a34a, #059669);
        border: none;
        border-radius: 12px;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        color: white;
    }
    
    .btn-green:hover {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        color: white;
    }
    
    .btn-outline-green {
        border: 2px solid #16a34a;
        border-radius: 12px;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        color: #16a34a;
        background: white;
    }
    
    .btn-outline-green:hover {
        background: #16a34a;
        color: white;
        transform: translateY(-1px);
    }
    
    .btn-external {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        border: none;
        border-radius: 12px;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        color: white;
    }
    
    .btn-external:hover {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        color: white;
    }
    
    .tag {
        display: inline-flex;
        align-items: center;
        background: #f0fdf4;
        color: #059669;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 500;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
    }
    
    .meta-item {
        display: flex;
        align-items: center;
        margin-bottom: 0.75rem;
        color: #6b7280;
        font-size: 0.875rem;
    }
    
    .meta-item svg {
        width: 1rem;
        height: 1rem;
        margin-right: 0.5rem;
        flex-shrink: 0;
    }
    
    .related-resource-card {
        background: white;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        padding: 1.5rem;
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .related-resource-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        border-color: #16a34a;
    }
    
    .file-download-card {
        background: #f8fafc;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        padding: 1.5rem;
        transition: all 0.3s ease;
    }
    
    .file-download-card:hover {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }
    
    .file-icon {
        width: 3rem;
        height: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        margin-right: 1rem;
        flex-shrink: 0;
    }
    
    .file-icon-document {
        background: #eff6ff;
        color: #3b82f6;
    }
    
    .file-icon-image {
        background: #fef3c7;
        color: #d97706;
    }
    
    .file-icon-video {
        background: #fce7f3;
        color: #db2777;
    }
    
    .file-icon-audio {
        background: #ecfdf5;
        color: #059669;
    }
    
    .image-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }
    
    .image-item {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }
    
    .image-item img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .image-item:hover img {
        transform: scale(1.05);
    }
    
    .category-badge {
        display: inline-flex;
        align-items: center;
        background: #f3f4f6;
        color: #4b5563;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
    }
    
    .external-url-section {
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        padding: 1.5rem;
        margin-top: 2rem;
    }
</style>
@endpush

@section('content')
<div class="font-inter">
    <!-- Reading Progress Bar -->
    <div id="reading-progress" class="fixed top-0 left-0 w-0 h-1 bg-green-600 z-50 transition-all duration-300"></div>

    <!-- Breadcrumb -->
    <section class="bg-gray-50 py-6 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-green-600 transition-colors">Home</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <a href="{{ route('resources.index') }}" class="text-gray-500 hover:text-green-600 transition-colors">Resources</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                @if($resource->resourceType)
                    @if($resource->resourceType->id == 1)
                        <a href="{{ route('policies') }}" class="text-gray-500 hover:text-green-600 transition-colors">Volunteering Policies</a>
                    @elseif($resource->resourceType->id == 2)
                        <a href="{{ route('reports') }}" class="text-gray-500 hover:text-green-600 transition-colors">Reports</a>
                    @elseif($resource->resourceType->id == 3)
                        <a href="{{ route('best-practices') }}" class="text-gray-500 hover:text-green-600 transition-colors">Best Practices</a>
                    @else
                        <a href="{{ route('resources.type', $resource->resourceType) }}" class="text-gray-500 hover:text-green-600 transition-colors">{{ $resource->resourceType->name }}</a>
                    @endif
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                @endif
                <span class="text-gray-900 font-medium">{{ Str::limit($resource->title, 50) }}</span>
            </nav>
        </div>
    </section>

    <!-- Header Section -->
    <section class="section-header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8 items-start justify-between">
                <div class="flex-1">
                    <h1 class="section-title">{{ $resource->title }}</h1>
                    @if($resource->description)
                        <p class="section-subtitle">
                            {{ Str::limit(strip_tags($resource->description), 200) }}
                        </p>
                    @endif
                </div>
                <div class="flex-shrink-0">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                        @if($resource->resourceType)
                            @if($resource->resourceType->id == 1) <!-- Policies -->
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            @elseif($resource->resourceType->id == 2) <!-- Reports -->
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            @else <!-- Best Practices -->
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                            @endif
                        @else
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid lg:grid-cols-4 gap-12">
            <!-- Content Area -->
            <div class="lg:col-span-3">
                <div class="resource-card">
                    <!-- Resource Meta Information -->
                    <div class="resource-meta">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-3">
                                <div class="meta-item">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H9m0 0H7m2 0v-5a2 2 0 012-2h2a2 2 0 012 2v5m-6 0V9a2 2 0 012-2h2a2 2 0 012 2v7"/>
                                    </svg>
                                    <span><strong>Organization:</strong> {{ $resource->organization?->name ?? 'General' }}</span>
                                </div>
                                
                                <div class="meta-item">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span><strong>Published:</strong> {{ $resource->published_date?->format('M d, Y') ?? $resource->created_at->format('M d, Y') }}</span>
                                </div>
                                
                                @if($resource->resourceType)
                                <div class="meta-item">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                    <span><strong>Type:</strong> {{ $resource->resourceType->name }}</span>
                                </div>
                                @endif
                            </div>
                            
                            <div class="space-y-3">
                                @if($resource->language)
                                <div class="meta-item">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                                    </svg>
                                    <span><strong>Language:</strong> {{ strtoupper($resource->language) }}</span>
                                </div>
                                @endif
                                
                                @if($resource->author)
                                <div class="meta-item">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span><strong>Author:</strong> {{ $resource->author }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                      
                        
                        <!-- Access Level Badge -->
                        <div class="mt-4">
                            @if($resource->access_level === 'members_only')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    Members Only
                                </span>
                            @elseif($resource->access_level === 'public')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
                                    </svg>
                                    Public Access
                                </span>
                            @endif
                            
                            @if($resource->featured)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800 ml-2">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                    Featured
                                </span>
                            @endif

                            @if($resource->external_url)
    <a href="{{ $resource->external_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800 ml-2 hover:bg-purple-200 transition-colors">
        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
            <path d="M10.5,11.5H8.5V15.5H10.5C11.3,15.5 12,14.8 12,14V13C12,12.2 11.3,11.5 10.5,11.5M10.5,12.5C10.8,12.5 11,12.7 11,13V14C11,14.3 10.8,14.5 10.5,14.5H9.5V12.5H10.5Z"/>
            <path d="M15.5,11.5H13.5V15.5H14.5V14H15.5V13H14.5V12.5H15.5V11.5Z"/>
        </svg>
        Open Resource
    </a>
@endif
                        </div>
                    </div>

                    <!-- Resource Content -->
                    <div class="resource-content">

                        @if($resource->description)
                            <div class="mb-6 @if($resource->external_url) mt-6 @endif">
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Description</h3>
                                <div class="prose max-w-none text-gray-700">
                                    {!! nl2br(e($resource->description)) !!}
                                </div>
                            </div>
                        @endif

                        @if($resource->content)
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Content</h3>
                                <div class="prose max-w-none">
                                    {!! $resource->content !!}
                                </div>
                            </div>
                        @endif

                        <!-- Image Gallery -->
                        @if($resource->getImageFiles()->count() > 0)
                            <div class="mt-8 pt-8 border-t border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Image Gallery</h3>
                                <div class="image-gallery">
                                    @foreach($resource->getImageFiles() as $image)
                                        <div class="image-item">
                                            <a href="{{ $image->getFileUrl() }}" target="_blank" rel="noopener">
                                                <img src="{{ $image->getThumbnailUrl() ?? $image->getFileUrl() }}" 
                                                     alt="{{ $image->description ?? $image->original_filename }}"
                                                     loading="lazy">
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- File Downloads -->
                        @if($resource->files && $resource->files->count() > 0)
                            <div class="mt-8 pt-8 border-t border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Files & Downloads</h3>
                                <div class="space-y-4">
                                    @foreach($resource->files as $file)
                                        <div class="file-download-card">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center flex-1">
                                                    @if($file->isDocument())
                                                        <div class="file-icon file-icon-document">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                            </svg>
                                                        </div>
                                                    @elseif($file->isImage())
                                                        <div class="file-icon file-icon-image">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                            </svg>
                                                        </div>
                                                    @elseif($file->isVideo())
                                                        <div class="file-icon file-icon-video">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                                            </svg>
                                                        </div>
                                                    @elseif($file->isAudio())
                                                        <div class="file-icon file-icon-audio">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                                                            </svg>
                                                        </div>
                                                    @else
                                                        <div class="file-icon file-icon-document">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                            </svg>
                                                        </div>
                                                    @endif
                                                    
                                                    <div class="flex-1">
                                                        <h4 class="font-medium text-gray-900">{{ $file->original_filename }}</h4>
                                                        <div class="flex items-center text-sm text-gray-500 mt-1">
                                                            <span>{{ $file->getHumanReadableSize() }}</span>
                                                            <span class="mx-2">•</span>
                                                            <span>{{ $file->file_type }}</span>
                                                            @if($file->download_count > 0)
                                                                <span class="mx-2">•</span>
                                                                <span>{{ $file->download_count }} downloads</span>
                                                            @endif
                                                        </div>
                                                        @if($file->description)
                                                            <p class="text-sm text-gray-600 mt-1">{{ $file->description }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                @if($resource->access_level === 'members_only' && !auth()->check())
                                                    <a href="{{ route('login') }}" class="btn-outline-green">
                                                        Login to Download
                                                    </a>
                                                @else
                                                    <a href="{{ route('resources.download', [$resource, $file->id]) }}" class="btn-green">
                                                        Download
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Related Resources -->
                @if($relatedResources->count())
                    <div class="mt-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Resources</h2>
                        <div class="grid md:grid-cols-2 gap-6">
                            @foreach($relatedResources as $related)
                                <div class="related-resource-card">
                                    <h3 class="font-semibold text-gray-900 mb-2 hover:text-green-600 transition-colors">
                                        <a href="{{ route('resources.show', $related) }}">{{ $related->title }}</a>
                                    </h3>
                                    <p class="text-gray-600 text-sm mb-3">{{ Str::limit(strip_tags($related->description), 120) }}</p>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-gray-500">{{ $related->organization?->name ?? 'General' }}</span>
                                        <a href="{{ route('resources.show', $related) }}" class="text-green-600 hover:text-green-700 text-sm font-medium">
                                            View Details →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="sticky top-8 space-y-6">
                    <!-- Quick Actions -->
                    <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
                        <div class="space-y-3">
                            @if($resource->access_level === 'members_only' && !auth()->check())
                                <a href="{{ route('login') }}" class="block w-full bg-white text-center px-4 py-3 rounded-xl font-semibold text-yellow-600 hover:bg-yellow-50 transition-colors">
                                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    Login to Access
                                </a>
                            @endif
                            
                            @if($resource->external_url)
                                <a href="{{ $resource->external_url }}" target="_blank" rel="noopener noreferrer" class="block w-full bg-white text-center px-4 py-3 rounded-xl font-semibold text-blue-600 hover:bg-blue-50 transition-colors">
                                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                    Open Resource
                                </a>
                            @endif
                            
                            @if($resource->resourceType)
                                @if($resource->resourceType->id == 1)
                                    <a href="{{ route('policies') }}" class="block w-full border-2 border-green-600 text-green-600 text-center px-4 py-3 rounded-xl font-semibold hover:bg-green-600 hover:text-white transition-colors">
                                        More Volunteering Policies
                                    </a>
                                @elseif($resource->resourceType->id == 2)
                                    <a href="{{ route('reports') }}" class="block w-full border-2 border-green-600 text-green-600 text-center px-4 py-3 rounded-xl font-semibold hover:bg-green-600 hover:text-white transition-colors">
                                        More Reports
                                    </a>
                                @elseif($resource->resourceType->id == 3)
                                    <a href="{{ route('best-practices') }}" class="block w-full border-2 border-green-600 text-green-600 text-center px-4 py-3 rounded-xl font-semibold hover:bg-green-600 hover:text-white transition-colors">
                                        More Best Practices
                                    </a>
                                @else
                                    <a href="{{ route('resources.type', $resource->resourceType) }}" class="block w-full border-2 border-green-600 text-green-600 text-center px-4 py-3 rounded-xl font-semibold hover:bg-green-600 hover:text-white transition-colors">
                                        More {{ $resource->resourceType->name }}
                                    </a>
                                @endif
                            @endif

                        </div>
                    </div>

                    <!-- Resource Stats -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Resource Stats</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Views</span>
                                <span class="font-semibold text-gray-900">{{ $resource->view_count ?? 0 }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Downloads</span>
                                <span class="font-semibold text-gray-900">{{ $resource->download_count ?? 0 }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Files</span>
                                <span class="font-semibold text-gray-900">{{ $resource->files->count() }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Images</span>
                                <span class="font-semibold text-gray-900">{{ $resource->getImageFiles()->count() }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Documents</span>
                                <span class="font-semibold text-gray-900">{{ $resource->getDocumentFiles()->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Reading progress indicator
    const progressBar = document.getElementById('reading-progress');
    
    function updateReadingProgress() {
        const scrollTop = window.pageYOffset;
        const docHeight = document.body.scrollHeight - window.innerHeight;
        const scrollPercent = scrollTop / docHeight;
        progressBar.style.width = (scrollPercent * 100) + '%';
    }

    window.addEventListener('scroll', updateReadingProgress);
});
</script>
@endpush
@endsection