@extends('layouts.app')

@section('title', $blog->title)

@push('styles')
<style>
    .gradient-bg { background: linear-gradient(135deg, #0F5132 0%, #16a34a 100%); }
    .font-inter { font-family: 'Inter', sans-serif; }
    
    /* Blog Content Styles */
    .blog-content {
        font-size: 1.125rem;
        line-height: 1.8;
        color: #374151;
    }
    .blog-content h1, .blog-content h2 { 
        font-size: 1.875rem; 
        font-weight: 700; 
        color: #111827; 
        margin: 2rem 0 1rem 0;
        line-height: 1.3;
    }
    .blog-content h3 { 
        font-size: 1.5rem; 
        font-weight: 600; 
        color: #111827; 
        margin: 1.75rem 0 0.875rem 0;
        line-height: 1.4;
    }
    .blog-content h4 { 
        font-size: 1.25rem; 
        font-weight: 600; 
        color: #111827; 
        margin: 1.5rem 0 0.75rem 0;
    }
    .blog-content p {
        margin-bottom: 1.5rem;
        text-align: justify;
    }
    .blog-content ul, .blog-content ol {
        margin: 1.5rem 0;
        padding-left: 2rem;
    }
    .blog-content li {
        margin-bottom: 0.75rem;
    }
    .blog-content blockquote {
        border-left: 4px solid #16a34a;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        padding: 1.5rem 2rem;
        margin: 2rem 0;
        border-radius: 0.75rem;
        font-style: italic;
        position: relative;
    }
    .blog-content blockquote::before {
        content: '"';
        font-size: 4rem;
        color: #16a34a;
        position: absolute;
        top: -10px;
        left: 20px;
        font-family: Georgia, serif;
    }
    .blog-content img {
        border-radius: 1rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        margin: 2rem auto;
        display: block;
    }
    .blog-content a {
        color: #16a34a;
        text-decoration: underline;
        text-decoration-color: transparent;
        transition: all 0.3s ease;
    }
    .blog-content a:hover {
        text-decoration-color: #16a34a;
        background: linear-gradient(135deg, rgba(22, 163, 74, 0.1) 0%, rgba(22, 163, 74, 0.05) 100%);
        padding: 2px 4px;
        border-radius: 4px;
    }

    /* Sidebar Styles */
    .sidebar-sticky {
        position: sticky;
        top: 2rem;
    }
    
    /* Progress Bar */
    .reading-progress {
        position: fixed;
        top: 0;
        left: 0;
        width: 0%;
        height: 3px;
        background: linear-gradient(90deg, #16a34a, #22c55e);
        z-index: 50;
        transition: width 0.3s ease;
    }

    /* Table of Contents */
    .toc-link {
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
    }
    .toc-link:hover, .toc-link.active {
        border-left-color: #16a34a;
        background: rgba(22, 163, 74, 0.1);
        transform: translateX(4px);
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease forwards;
    }

    /* Mobile adjustments */
    @media (max-width: 1024px) {
        .sidebar-sticky {
            position: relative;
            top: 0;
        }
    }
</style>
@endpush

@section('content')
<div class="reading-progress"></div>

<div class="font-inter bg-gray-50 min-h-screen">
    <!-- Compact Header -->
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center space-x-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-green-600 transition-colors">Home</a>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <a href="{{ route('blog.public') }}" class="hover:text-green-600 transition-colors">Blog</a>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="text-green-600 font-medium">{{ Str::limit($blog->title, 50) }}</span>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid lg:grid-cols-4 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-3">
                <!-- Article Header -->
                <header class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 mb-8 animate-fade-in-up">
                    @if($blog->category)
                    <div class="mb-4">
                        <span class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            {{ $blog->category->name }}
                        </span>
                    </div>
                    @endif

                    <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 leading-tight mb-6">
                        {{ $blog->title }}
                    </h1>

                    <!-- Meta Information -->
                    <div class="flex flex-wrap items-center gap-6 text-sm text-gray-600 mb-6">
                        @if($blog->author)
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mr-3">
                                @if($blog->author->avatar)
                                    <img src="{{ asset('storage/avatars/' . $blog->author->avatar) }}" alt="{{ $blog->author->name }}" class="w-10 h-10 rounded-full object-cover">
                                @else
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">{{ $blog->author->name }}</div>
                                <div class="text-gray-500">Author</div>
                            </div>
                        </div>
                        @endif

                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10m12-10v10m-2-6h-8m8-4h-8"/>
                            </svg>
                            {{ optional($blog->published_at)->format('M d, Y') }}
                        </div>

                        @if($blog->reading_time)
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $blog->reading_time }} min read
                        </div>
                        @endif

                        @if($blog->views_count)
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            {{ number_format($blog->views_count) }} views
                        </div>
                        @endif
                    </div>


                </header>

                <!-- Featured Image -->
                @if($blog->featured_image)
                <div class="mb-8 animate-fade-in-up" style="animation-delay: 0.2s;">
                    <img src="{{  $blog->featured_image }}" 
                         alt="{{ $blog->title }}" 
                         class="w-full h-64 md:h-96 object-cover rounded-2xl shadow-lg">
                </div>
                @endif

                <!-- Article Content -->
                <article class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 animate-fade-in-up" style="animation-delay: 0.4s;">
                    <div class="blog-content" id="blog-content">
                        {!! $blog->content !!}
                    </div>
                </article>

                                    <!-- Share Buttons -->
                                    <div class="flex items-center space-x-3 pt-6 border-t border-gray-200">
                                        <span class="text-sm font-medium text-gray-700">Share:</span>
                                        <div class="flex space-x-2">
                                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($blog->title) }}" 
                                               target="_blank" rel="noopener noreferrer"
                                               class="w-9 h-9 bg-blue-500 text-white rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                                </svg>
                                            </a>
                                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" 
                                               target="_blank" rel="noopener noreferrer"
                                               class="w-9 h-9 bg-blue-600 text-white rounded-lg flex items-center justify-center hover:bg-blue-700 transition-colors">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                                </svg>
                                            </a>
                                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" 
                                               target="_blank" rel="noopener noreferrer"
                                               class="w-9 h-9 bg-blue-700 text-white rounded-lg flex items-center justify-center hover:bg-blue-800 transition-colors">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                                </svg>
                                            </a>
                                            <button onclick="copyToClipboard()" 
                                                    class="w-9 h-9 bg-gray-500 text-white rounded-lg flex items-center justify-center hover:bg-gray-600 transition-colors"
                                                    title="Copy link">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>

                <!-- Author Bio -->
                @if($blog->author)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 mt-8 animate-fade-in-up" style="animation-delay: 0.6s;">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        About the Author
                    </h3>
                    <div class="flex items-start space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center flex-shrink-0">
                            @if($blog->author->avatar)
                                <img src="{{ asset('storage/avatars/' . $blog->author->avatar) }}" alt="{{ $blog->author->name }}" class="w-16 h-16 rounded-xl object-cover">
                            @else
                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h4 class="text-lg font-bold text-gray-900 mb-2">{{ $blog->author->name }}</h4>
                            @if($blog->author->bio)
                                <p class="text-gray-600 mb-3">{{ $blog->author->bio }}</p>
                            @else
                                <p class="text-gray-600 mb-3">Content author and contributor to AU-VLP.</p>
                            @endif
                            
                            @if($blog->organization)
                            <div class="flex items-center text-sm text-gray-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                {{ $blog->organization->name }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <aside class="lg:col-span-1">
                <div class="sidebar-sticky space-y-6">
                    <!-- Table of Contents -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                            </svg>
                            Table of Contents
                        </h3>
                        <div id="table-of-contents" class="space-y-2">
                            <!-- Generated by JavaScript -->
                        </div>
                    </div>

                    <!-- Newsletter Signup -->
                    <div class="bg-gradient-to-br from-green-600 to-green-700 rounded-2xl p-6 text-white">
                        <h3 class="text-lg font-bold mb-2">Stay Updated</h3>
                        <p class="text-green-100 text-sm mb-4">Get the latest articles delivered to your inbox.</p>
                        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="space-y-3">
                            @csrf
                            <input type="email" name="email" placeholder="Enter your email" required
                                   class="w-full px-3 py-2 rounded-lg border-0 text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white">
                            <button type="submit" 
                                    class="w-full bg-white text-green-600 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                                Subscribe
                            </button>
                        </form>
                    </div>

                    <!-- Related Articles -->
                    @if($relatedBlogs->count())
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Related Articles
                        </h3>
                        <div class="space-y-4">
                            @foreach($relatedBlogs as $related)
                            <a href="{{ route('blog.public.show', $related->slug) }}" class="block group">
                                <div class="flex space-x-3">
                                    <div class="w-16 h-16 bg-gray-200 rounded-lg flex-shrink-0 overflow-hidden">
                                        @if($related->featured_image)
                                            <img src="{{ asset('storage/blogs/' . $related->featured_image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-gradient-to-br from-gray-400 to-gray-500"></div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-semibold text-gray-900 group-hover:text-green-600 transition-colors line-clamp-2 mb-1">
                                            {{ $related->title }}
                                        </h4>
                                        <p class="text-xs text-gray-500">
                                            {{ optional($related->published_at)->format('M d, Y') }}
                                        </p>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <a href="{{ route('blog.public') }}" class="text-green-600 text-sm font-medium hover:text-green-700 transition-colors">
                                View all articles →
                            </a>
                        </div>
                    </div>
                    @endif

                    <!-- Social Media -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"/>
                            </svg>
                            Follow AU-VLP
                        </h3>
                        <div class="grid grid-cols-2 gap-3">
                            <a href="https://twitter.com/AfricanUnion" target="_blank" rel="noopener noreferrer" 
                               class="flex items-center justify-center p-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                </svg>
                            </a>
                            <a href="https://www.facebook.com/AfricanUnionCommission" target="_blank" rel="noopener noreferrer" 
                               class="flex items-center justify-center p-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>
                            <a href="https://www.linkedin.com/company/african-union" target="_blank" rel="noopener noreferrer" 
                               class="flex items-center justify-center p-3 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </a>
                            <a href="https://www.instagram.com/africanunion_official" target="_blank" rel="noopener noreferrer" 
                               class="flex items-center justify-center p-3 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Call to Action -->
                    @guest
                    <div class="bg-gradient-to-br from-green-600 to-green-700 rounded-2xl p-6 text-white">
                        <h3 class="text-lg font-bold mb-2">Join AU-VLP</h3>
                        <p class="text-green-100 text-sm mb-4">Connect with volunteers across Africa and make a difference.</p>
                        <div class="space-y-2">
                            <a href="{{ route('registration.volunteer.start') }}" 
                               class="block w-full bg-white text-green-600 text-center py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                                Join as Volunteer
                            </a>
                            <a href="{{ route('registration.organization.start') }}" 
                               class="block w-full border border-white text-white text-center py-2 rounded-lg font-semibold hover:bg-white/10 transition-colors">
                                Register Organization
                            </a>
                        </div>
                    </div>
                    @endguest
                </div>
            </aside>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Reading Progress Bar
    const progressBar = document.querySelector('.reading-progress');
    const content = document.getElementById('blog-content');
    
    function updateProgress() {
        const scrollTop = window.pageYOffset;
        const docHeight = document.body.scrollHeight - window.innerHeight;
        const scrollPercent = (scrollTop / docHeight) * 100;
        progressBar.style.width = scrollPercent + '%';
    }
    
    window.addEventListener('scroll', updateProgress);
    
    // Generate Table of Contents
    const tocContainer = document.getElementById('table-of-contents');
    const headings = content.querySelectorAll('h1, h2, h3, h4');
    
    if (headings.length > 0) {
        headings.forEach((heading, index) => {
            const id = 'heading-' + index;
            heading.id = id;
            
            const link = document.createElement('a');
            link.href = '#' + id;
            link.className = 'toc-link block py-2 px-3 text-sm text-gray-600 hover:text-green-600 rounded-lg transition-all';
            link.textContent = heading.textContent;
            
            // Add indentation based on heading level
            const level = parseInt(heading.tagName.substring(1));
            link.style.paddingLeft = (level - 1) * 0.75 + 1 + 'rem';
            
            tocContainer.appendChild(link);
        });
        
        // Highlight active section
        const tocLinks = document.querySelectorAll('.toc-link');
        
        function highlightActiveSection() {
            let current = '';
            headings.forEach(heading => {
                const rect = heading.getBoundingClientRect();
                if (rect.top <= 100) {
                    current = heading.id;
                }
            });
            
            tocLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        }
        
        window.addEventListener('scroll', highlightActiveSection);
        highlightActiveSection();
    } else {
        tocContainer.innerHTML = '<p class="text-sm text-gray-500">No headings found in this article.</p>';
    }
    
    // Smooth scrolling for TOC links
    document.querySelectorAll('.toc-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const target = document.getElementById(targetId);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

// Copy to clipboard function
function copyToClipboard() {
    navigator.clipboard.writeText(window.location.href).then(function() {
        const button = event.target.closest('button');
        const originalHTML = button.innerHTML;
        button.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
        button.classList.add('bg-green-500', 'hover:bg-green-600');
        button.classList.remove('bg-gray-500', 'hover:bg-gray-600');
        
        setTimeout(() => {
            button.innerHTML = originalHTML;
            button.classList.remove('bg-green-500', 'hover:bg-green-600');
            button.classList.add('bg-gray-500', 'hover:bg-gray-600');
        }, 2000);
    });
}
</script>
@endpush
@endsection