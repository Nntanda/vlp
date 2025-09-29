@extends('layouts.app')

@section('title', 'Latest News - AU-VLP')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .font-inter { font-family: 'Inter', sans-serif; }
    .gradient-bg { background: linear-gradient(135deg, #0F5132 0%, #16a34a 100%); }
    .hover-scale { transition: transform 0.3s ease; }
    .hover-scale:hover { transform: scale(1.02); }
    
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
        animation: fadeInUp 0.6s ease-out forwards;
    }
    
    .news-card {
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
    }
    
    .news-card:hover {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        border-color: #16a34a;
        transform: translateY(-4px);
    }
    
    .filter-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .filter-btn {
        transition: all 0.3s ease;
    }
    
    .filter-btn.active {
        background: #16a34a;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
    }
    
    .search-container {
        position: relative;
    }
    
    .search-input {
        padding-left: 3rem;
        transition: all 0.3s ease;
    }
    
    .search-input:focus {
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
    }
    
    .category-tag {
        background: linear-gradient(135deg, #16a34a, #15803d);
        color: white;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        display: inline-block;
    }
</style>
@endpush

@section('content')
<div class="font-inter">
    <!-- Hero Section -->
    <section class="gradient-bg py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="animate-fade-in-up">
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">
                    Latest <span class="bg-gradient-to-r from-yellow-400 to-yellow-300 bg-clip-text text-transparent">News</span>
                </h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto mb-8">
                    Stay informed with the latest updates, announcements, and success stories from the African Union Volunteer Leadership Platform
                </p>
                
                <!-- Search Bar -->
                <div class="max-w-2xl mx-auto">
                    <form method="GET" action="{{ route('news.public') }}" class="search-container">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Search news articles..." 
                                   class="search-input block w-full pl-10 pr-3 py-4 border border-gray-300 rounded-2xl leading-5 bg-white/90 backdrop-blur-sm placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            
                            <!-- Preserve filters in search -->
                            @if(request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif
                            @if(request('region'))
                                <input type="hidden" name="region" value="{{ request('region') }}">
                            @endif
                            
                            @if(request('search'))
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <a href="{{ route('news.public', array_filter(['category' => request('category'), 'region' => request('region')])) }}" 
                                   class="text-gray-400 hover:text-gray-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </a>
                            </div>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Filters Section -->
    <section class="py-8 bg-gray-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="filter-card rounded-2xl p-6 shadow-lg">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    
                    <!-- Categories Filter -->
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a2 2 0 012-2z"/>
                            </svg>
                            Categories
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('news.public', array_filter(['search' => request('search'), 'region' => request('region')])) }}" 
                               class="filter-btn px-4 py-2 rounded-lg text-sm font-medium border {{ !request('category') ? 'active' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50' }}">
                                All Categories
                            </a>
                            @foreach($categories as $category)
                            <a href="{{ route('news.public', array_filter(['search' => request('search'), 'region' => request('region'), 'category' => $category->slug])) }}" 
                               class="filter-btn px-4 py-2 rounded-lg text-sm font-medium border {{ request('category') == $category->slug ? 'active' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50' }}">
                                {{ $category->name }}
                                <span class="ml-1 text-xs opacity-75">({{ $category->published_news_count ?? 0 }})</span>
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Regions Filter -->
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            Regions
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('news.public', array_filter(['search' => request('search'), 'category' => request('category')])) }}" 
                               class="filter-btn px-4 py-2 rounded-lg text-sm font-medium border {{ !request('region') ? 'active' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50' }}">
                                All Regions
                            </a>
                            @foreach($regions as $region)
                            <a href="{{ route('news.public', array_filter(['search' => request('search'), 'category' => request('category'), 'region' => $region->id])) }}" 
                               class="filter-btn px-4 py-2 rounded-lg text-sm font-medium border {{ request('region') == $region->id ? 'active' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50' }}">
                                {{ $region->name }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Active Filters Summary -->
                @if(request('search') || request('category') || request('region'))
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <span class="font-medium">Active filters:</span>
                            @if(request('search'))
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-md text-xs">
                                    Search: "{{ request('search') }}"
                                </span>
                            @endif
                            @if(request('category'))
                                @php
                                    $selectedCategory = $categories->firstWhere('slug', request('category'));
                                @endphp
                                @if($selectedCategory)
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-md text-xs">
                                    Category: {{ $selectedCategory->name }}
                                </span>
                                @endif
                            @endif
                            @if(request('region'))
                                @php
                                    $selectedRegion = $regions->firstWhere('id', request('region'));
                                @endphp
                                @if($selectedRegion)
                                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-md text-xs">
                                    Region: {{ $selectedRegion->name }}
                                </span>
                                @endif
                            @endif
                        </div>
                        <a href="{{ route('news.public') }}" 
                           class="text-sm text-green-600 hover:text-green-700 font-medium">
                            Clear all filters
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- News Content -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Results Summary -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">
                            @if(request('search'))
                                Search Results
                            @elseif(request('category') || request('region'))
                                Filtered News
                            @else
                                Latest News
                            @endif
                        </h2>
                        <p class="text-gray-600">
                            Showing {{ $news->count() }} of {{ $news->total() }} {{ Str::plural('article', $news->total()) }}
                        </p>
                    </div>
                    
                    <!-- Sort Options -->
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-600">Sort by:</span>
                        <select onchange="updateSort(this.value)" class="text-sm border border-gray-300 rounded-lg px-3 py-1 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Latest First</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                        </select>
                    </div>
                </div>
            </div>

            @if($news->count() > 0)
                <!-- News Grid -->
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    @foreach($news as $article)
                    <article class="news-card bg-white rounded-2xl shadow-md overflow-hidden hover-scale animate-fade-in-up" 
                             style="animation-delay: {{ $loop->index * 0.1 }}s">
                        
                        <!-- Featured Image -->
                        <div class="h-56 bg-gradient-to-br from-gray-400 to-gray-600 relative overflow-hidden">
                            @if($article->featured_image)
                                <img src="{{ asset('storage/news/' . $article->featured_image) }}" 
                                     alt="{{ $article->title }}" 
                                     class="w-full h-full object-cover transition-transform duration-700 hover:scale-110">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m0 0V6a2 2 0 012-2h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                            @endif
                            
                            <!-- Overlay with Date -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                            <div class="absolute top-4 right-4">
                                <span class="bg-white/20 backdrop-blur-sm text-white px-3 py-1 rounded-full text-sm font-medium">
                                    {{ $article->published_at->format('M d, Y') }}
                                </span>
                            </div>
                            
                            <!-- Category Badge -->
                            @if($article->category)
                            <div class="absolute top-4 left-4">
                                <span class="category-tag">
                                    {{ $article->category->name }}
                                </span>
                            </div>
                            @elseif($article->organization)
                            <div class="absolute bottom-4 left-4">
                                <span class="bg-green-600 text-white px-2 py-1 rounded-full text-xs font-medium">
                                    {{ $article->organization->name }}
                                </span>
                            </div>
                            @endif
                        </div>
                        
                        <!-- Content -->
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center space-x-3 text-sm text-gray-500">
                                    <time datetime="{{ $article->published_at->format('Y-m-d') }}">
                                        {{ $article->published_at->format('M d, Y') }}
                                    </time>
                                    @if($article->region)
                                    <span class="flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        </svg>
                                        {{ $article->region->name }}
                                    </span>
                                    @endif
                                </div>
                                
                                @if($article->views_count)
                                <div class="flex items-center text-gray-400 text-sm">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    {{ number_format($article->views_count) }}
                                </div>
                                @endif
                            </div>
                            
                            <h2 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 hover:text-green-600 transition-colors">
                                <a href="{{ route('news.public.show', $article->slug) }}">
                                    {{ $article->title }}
                                </a>
                            </h2>
                            
                            <p class="text-gray-600 mb-4 line-clamp-3 leading-relaxed">
                                {{ Str::limit(strip_tags($article->description ?? $article->content), 150) }}
                            </p>
                            
                            <!-- Read More Button -->
                            <div class="flex items-center justify-between">
                                <a href="{{ route('news.public.show', $article->slug) }}" 
                                   class="inline-flex items-center text-green-600 font-semibold hover:text-green-700 transition-colors group">
                                    Read More
                                    <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                    </svg>
                                </a>
                                
                                <span class="text-xs text-gray-400">
                                    {{ $article->published_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($news->hasPages())
                <div class="flex justify-center">
                    <div class="bg-white rounded-2xl shadow-lg p-4">
                        {{ $news->appends(request()->query())->links('pagination::tailwind') }}
                    </div>
                </div>
                @endif

            @else
                <!-- No Results State -->
                <div class="text-center py-20">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m0 0V6a2 2 0 012-2h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    
                    @if(request('search') || request('category') || request('region'))
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">No Results Found</h3>
                        <p class="text-gray-600 max-w-md mx-auto mb-8">
                            We couldn't find any news articles matching your filters. Try adjusting your search criteria or browse all articles.
                        </p>
                        <div class="space-y-4">
                            <a href="{{ route('news.public') }}" 
                               class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors">
                                View All News
                            </a>
                        </div>
                    @else
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">No News Available</h3>
                        <p class="text-gray-600 max-w-md mx-auto mb-8">
                            Latest news and updates will be posted here. Check back soon for new content.
                        </p>
                        <a href="{{ route('home') }}" 
                           class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors">
                            Back to Home
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-3xl p-10">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">
                    Stay Updated with <span class="text-green-600">AU-VLP News</span>
                </h2>
                <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                    Subscribe to our newsletter and never miss important updates, opportunities, and success stories from across Africa.
                </p>
                
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-4 justify-center max-w-lg mx-auto">
                    @csrf
                    <input type="email" 
                           name="email" 
                           placeholder="Enter your email address" 
                           required
                           class="flex-1 px-6 py-3 border border-green-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <button type="submit" 
                            class="bg-green-600 text-white px-8 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors whitespace-nowrap">
                        Subscribe Now
                    </button>
                </form>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add staggered animation to news cards
    const cards = document.querySelectorAll('.news-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });

    // Enhanced search functionality
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                this.value = '';
                this.blur();
            }
        });
    }

    // Smooth scroll for pagination
    const paginationLinks = document.querySelectorAll('.pagination a');
    paginationLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            setTimeout(() => {
                document.querySelector('section').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 100);
        });
    });
});

// Sort functionality
function updateSort(sortValue) {
    const url = new URL(window.location);
    url.searchParams.set('sort', sortValue);
    url.searchParams.delete('page'); // Reset to first page when sorting
    window.location.href = url.toString();
}
</script>
@endpush
@endsection