@extends('layouts.app')

@section('title', $blog->title)

@push('styles')
<style>
    .gradient-bg { background: linear-gradient(135deg, #0F5132 0%, #16a34a 100%); }
    .glass-effect {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .hover-scale { transition: transform 0.3s ease; }
    .hover-scale:hover { transform: scale(1.02); }
    
    .blog-content h2, .blog-content h3, .blog-content h4 {
        color: #1f2937;
        font-weight: 600;
        margin: 1.5rem 0 0.75rem 0;
    }
    .blog-content h2 { font-size: 1.5rem; }
    .blog-content h3 { font-size: 1.25rem; }
    .blog-content p {
        margin-bottom: 1rem;
        line-height: 1.7;
        color: #4b5563;
    }
    .blog-content ul, .blog-content ol {
        margin: 1rem 0;
        padding-left: 1.5rem;
    }
    .blog-content li {
        margin-bottom: 0.5rem;
        line-height: 1.6;
        color: #4b5563;
    }
    .blog-content blockquote {
        border-left: 4px solid #16a34a;
        padding-left: 1rem;
        margin: 1.5rem 0;
        font-style: italic;
        background: #f0fdf4;
        padding: 1rem;
        border-radius: 0.5rem;
    }
    .blog-content img {
        border-radius: 0.75rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
</style>
@endpush

@section('content')
<div class="font-inter">
    <!-- Hero Section -->
    <section class="relative py-16 gradient-bg">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-10 left-10 w-20 h-20 bg-yellow-400/10 rounded-full animate-pulse"></div>
            <div class="absolute bottom-10 right-16 w-16 h-16 bg-white/10 rounded-full animate-pulse" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 right-8 w-12 h-12 bg-green-400/20 rounded-full animate-pulse" style="animation-delay: 4s;"></div>
        </div>
        
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <!-- Breadcrumb -->
                <nav class="mb-8">
                    <div class="flex items-center justify-center space-x-2 text-sm text-gray-300">
                        <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <a href="{{ route('blog.index') }}" class="hover:text-white transition-colors">Blog</a>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-yellow-300">Article</span>
                    </div>
                </nav>

                <!-- Blog Category -->
                @if($blog->category)
                <div class="mb-4">
                    <a href="{{ route('blog.category', $blog->category->slug) }}" 
                       class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full text-white text-sm font-medium hover:bg-white/20 transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        {{ $blog->category->name }}
                    </a>
                </div>
                @endif

                <!-- Title -->
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-tight">
                    {{ $blog->title }}
                </h1>

                <!-- Meta Information -->
                <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-6 text-gray-300 mb-8">
                    @if($blog->author)
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mr-3">
                            @if($blog->author->avatar)
                                <img src="{{ $blog->author->avatar }}" alt="{{ $blog->author->name }}" class="w-10 h-10 rounded-full object-cover">
                            @else
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                            @endif
                        </div>
                        <div>
                            <div class="font-medium text-white">{{ $blog->author->name }}</div>
                            <div class="text-sm text-gray-300">Author</div>
                        </div>
                    </div>
                    @endif

                    <div class="flex items-center text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10m12-10v10m-2-6h-8m8-4h-8"/>
                        </svg>
                        {{ optional($blog->published_at)->format('M d, Y') }}
                    </div>

                    @if($blog->reading_time)
                    <div class="flex items-center text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $blog->reading_time }} min read
                    </div>
                    @endif

                    @if($blog->views_count)
                    <div class="flex items-center text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        {{ number_format($blog->views_count) }} views
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-4 gap-12">
                <!-- Blog Content -->
                <div class="lg:col-span-3">
                    <!-- Featured Image -->
                    @if($blog->featured_image)
                    <div class="mb-10">
                        <img src="{{ $blog->featured_image }}" 
                             alt="{{ $blog->title }}" 
                             class="w-full h-64 md:h-80 object-cover rounded-2xl shadow-xl">
                    </div>
                    @endif

                    <!-- Blog Content -->
                    <article class="bg-white">
                        <div class="blog-content prose prose-lg max-w-none text-gray-700">
                            {!! $blog->content !!}
                        </div>

                        <!-- Share Section -->
                        <div class="mt-12 pt-8 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <span class="text-sm font-medium text-gray-700">Share this article:</span>
                                    <div class="flex space-x-3">
                                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($blog->title) }}" 
                                           target="_blank"
                                           class="w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                            </svg>
                                        </a>
                                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" 
                                           target="_blank"
                                           class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition-colors">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                            </svg>
                                        </a>
                                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" 
                                           target="_blank"
                                           class="w-10 h-10 bg-blue-700 text-white rounded-full flex items-center justify-center hover:bg-blue-800 transition-colors">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                
                                <!-- Tags if available -->
                                @if(isset($blog->tags) && $blog->tags)
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm font-medium text-gray-700">Tags:</span>
                                    <div class="flex space-x-2">
                                        @foreach(explode(',', $blog->tags) as $tag)
                                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-medium">
                                            {{ trim($tag) }}
                                        </span>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </article>

                    <!-- Navigation -->
                    <div class="flex flex-col sm:flex-row justify-between items-center mt-12 pt-8 border-t border-gray-200 space-y-4 sm:space-y-0">
                        @if($previousBlog)
                        <a href="{{ route('blog.show', $previousBlog->slug) }}" 
                           class="group flex items-center space-x-3 text-gray-600 hover:text-green-600 transition-colors">
                            <div class="w-10 h-10 bg-gray-100 group-hover:bg-green-100 rounded-full flex items-center justify-center transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <div class="text-xs text-gray-500 uppercase tracking-wide">Previous</div>
                                <div class="font-medium">{{ Str::limit($previousBlog->title, 40) }}</div>
                            </div>
                        </a>
                        @else
                        <div></div>
                        @endif

                        @if($nextBlog)
                        <a href="{{ route('blog.show', $nextBlog->slug) }}" 
                           class="group flex items-center space-x-3 text-gray-600 hover:text-green-600 transition-colors">
                            <div class="text-right">
                                <div class="text-xs text-gray-500 uppercase tracking-wide">Next</div>
                                <div class="font-medium">{{ Str::limit($nextBlog->title, 40) }}</div>
                            </div>
                            <div class="w-10 h-10 bg-gray-100 group-hover:bg-green-100 rounded-full flex items-center justify-center transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>
                        @endif
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="sticky top-8 space-y-6">
                        <!-- Author Info -->
                        @if($blog->author)
                        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-6">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                    @if($blog->author->avatar)
                                        <img src="{{ $blog->author->avatar }}" alt="{{ $blog->author->name }}" class="w-16 h-16 rounded-full object-cover">
                                    @else
                                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $blog->author->name }}</h3>
                                @if($blog->author->bio)
                                <p class="text-sm text-gray-600 mb-4">{{ Str::limit($blog->author->bio, 100) }}</p>
                                @endif
                                <div class="flex justify-center space-x-3">
                                    @if($blog->author->twitter)
                                    <a href="{{ $blog->author->twitter }}" class="text-blue-500 hover:text-blue-600">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                                    </a>
                                    @endif
                                    @if($blog->author->linkedin)
                                    <a href="{{ $blog->author->linkedin }}" class="text-blue-700 hover:text-blue-800">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Categories -->
                        @if(isset($categories) && $categories->count())
                        <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                                Categories
                            </h3>
                            <div class="space-y-2">
                                @foreach($categories as $cat)
                                <a href="{{ route('blog.category', $cat->slug) }}" 
                                   class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 transition-colors group">
                                    <span class="text-gray-700 group-hover:text-green-600 font-medium">{{ $cat->name }}</span>
                                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">{{ $cat->posts_count ?? 0 }}</span>
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Newsletter Signup -->
                        <div class="bg-gradient-to-br from-green-600 to-green-700 rounded-2xl p-6 text-white">
                            <h3 class="text-lg font-bold mb-2">Stay Updated</h3>
                            <p class="text-green-100 text-sm mb-4">Get the latest blog posts delivered to your inbox.</p>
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
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Posts -->
    @if($relatedBlogs->count())
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Related Articles</h2>
                <div class="w-16 h-1 bg-gradient-to-r from-green-500 to-green-600 mx-auto"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($relatedBlogs as $related)
                <article class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden hover-scale border border-gray-100">
                    <div class="h-48 bg-gradient-to-br from-gray-400 to-gray-600 relative"
                         @if($related->featured_image) style="background-image: url('{{ $related->featured_image }}'); background-size: cover; background-position: center;" @endif>
                        <div class="absolute inset-0 bg-black/20"></div>
                        <div class="absolute top-4 right-4">
                            <span class="bg-black/20 backdrop-blur-sm text-white px-2 py-1 rounded-md text-xs">
                                {{ optional($related->published_at)->format('M d') }}
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 hover:text-green-600 transition-colors">
                            <a href="{{ route('blog.show', $related->slug) }}">{{ $related->title }}</a>
                        </h3>
                        @if($related->excerpt)
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ Str::limit($related->excerpt, 120) }}</p>
                        @endif
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500">
                                {{ optional($related->published_at)->format('M d, Y') }}
                            </span>
                            <a href="{{ route('blog.show', $related->slug) }}" 
                               class="text-green-600 font-semibold hover:text-green-700 transition-colors text-sm">
                                Read More →
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</div>
@endsection