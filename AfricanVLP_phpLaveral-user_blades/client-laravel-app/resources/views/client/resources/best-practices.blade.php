@extends('layouts.app')

@section('title', 'Best Practices - AU-VLP')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .font-inter { font-family: 'Inter', sans-serif; }
    .gradient-bg { background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); }
    
    .practice-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
        border-left: 4px solid #ea580c;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    
    .practice-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        border-left-color: #dc2626;
    }
    
    .feature-card {
        background: linear-gradient(135deg, #fff7ed, #fed7aa);
        border: 1px solid #fdba74;
        border-radius: 16px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    
    .feature-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    
    .access-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .search-input {
        border-radius: 12px;
        border: 2px solid #e5e7eb;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }
    
    .search-input:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.1);
        outline: none;
    }
    
    .btn-orange {
        background: linear-gradient(135deg, #ea580c, #dc2626);
        border: none;
        border-radius: 12px;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        color: white;
    }
    
    .btn-orange:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        color: white;
    }
    
    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
        padding: 1.5rem 0;
    }
    
    .pagination {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        background: white;
    }
    
    .pagination li {
        margin: 0;
    }
    
    .pagination li a,
    .pagination li span {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem 1rem;
        min-width: 3rem;
        border: 1px solid #e5e7eb;
        background: white;
        color: #4b5563;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    
    .pagination li:not(:last-child) a,
    .pagination li:not(:last-child) span {
        border-right: none;
    }
    
    .pagination li a:hover {
        background: #f3f4f6;
        color: #ea580c;
    }
    
    .pagination li.active span {
        background: linear-gradient(135deg, #ea580c, #dc2626);
        color: white;
        border-color: #ea580c;
    }
    
    .pagination li.disabled span {
        background: #f9fafb;
        color: #9ca3af;
        cursor: not-allowed;
    }
    
    .section-header {
        background: linear-gradient(135deg, #0F5132 0%, #16a34a 100%);
        padding: 3rem 0;
        margin-bottom: 2rem;
    }
    
    .section-title {
        color: white;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }
    
    .section-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.25rem;
        max-width: 600px;
    }
    

    
    .tag {
        display: inline-flex;
        align-items: center;
        background: #fff7ed;
        color: #ea580c;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
    }
</style>
@endpush

@section('content')
<div class="font-inter">
    <!-- Reading Progress Bar -->
    <div id="reading-progress" class="fixed top-0 left-0 w-0 h-1 bg-orange-600 z-50 transition-all duration-300"></div>

    <!-- Breadcrumb -->
    <section class="bg-gray-50 py-6 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-orange-600 transition-colors">Home</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <a href="{{ route('resources.index') }}" class="text-gray-500 hover:text-orange-600 transition-colors">Resources</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-gray-900 font-medium">Best Practices</span>
            </nav>
        </div>
    </section>

    <!-- Header Section -->
    <section class="section-header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8 items-center justify-between">
                <div class="flex-1">
                    <h1 class="section-title">Best Practices</h1>
                    <p class="section-subtitle">
                        Guidelines, methodologies, and proven strategies for effective volunteering
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-4 gap-12">
                <!-- Content Area -->
                <div class="lg:col-span-3">
                    <!-- Search and Filters -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-gray-100">
                        <form method="GET" class="space-y-4">
                            <div class="grid md:grid-cols-3 gap-4">
                                <div class="md:col-span-1">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Search Best Practices</label>
                                    <input type="text" name="search" value="{{ request('search') }}" 
                                           placeholder="Search best practices..." 
                                           class="search-input w-full">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Organization</label>
                                    <select name="organization_id" class="search-input w-full">
                                        <option value="">All Organizations</option>
                                        @foreach($organizations as $org)
                                        <option value="{{ $org->id }}" @selected(request('organization_id')==$org->id)>{{ $org->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Language</label>
                                    <select name="language" class="search-input w-full">
                                        <option value="">Any Language</option>
                                        <option value="en" @selected(request('language')=='en')>English</option>
                                        <option value="fr" @selected(request('language')=='fr')>French</option>
                                        <option value="ar" @selected(request('language')=='ar')>Arabic</option>
                                        <option value="pt" @selected(request('language')=='pt')>Portuguese</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <button type="submit" class="btn-orange">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    Search Guides
                                </button>
                                <a href="{{ route('best-practices') }}" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-semibold hover:bg-gray-200 transition-colors">
                                    Reset Filters
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Best Practices List -->
                    <div class="space-y-6">
                        @forelse($resources as $practice)
                            <article class="practice-card p-6">
                                <div class="flex flex-col lg:flex-row lg:items-start justify-between mb-4">
                                    <div class="flex-1">
                                        <h2 class="text-xl font-bold text-gray-900 mb-2 hover:text-orange-600 transition-colors">
                                            <a href="{{ route('resources.show', $practice) }}" class="text-decoration-none">
                                                {{ $practice->title }}
                                            </a>
                                        </h2>
                                        
                                        <!-- Meta Information -->
                                        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-3">
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H9m0 0H7m2 0v-5a2 2 0 012-2h2a2 2 0 012 2v5m-6 0V9a2 2 0 012-2h2a2 2 0 012 2v7"/>
                                                </svg>
                                                {{ $practice->organization?->name ?? 'General Best Practice' }}
                                            </div>
                                            
                                            @if($practice->language)
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                                                </svg>
                                                {{ strtoupper($practice->language) }}
                                            </div>
                                            @endif
                                            
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                {{ $practice->created_at->format('M d, Y') }}
                                            </div>
                                        </div>
                                        
                                    </div>
                                    
                                    <!-- Access Level Badge -->
                                    @if($practice->access_level === 'members_only')
                                        <span class="access-badge bg-yellow-100 text-yellow-800 mt-2 lg:mt-0">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                            </svg>
                                            Members Only
                                        </span>
                                    @elseif($practice->access_level === 'public')
                                        <span class="access-badge bg-orange-100 text-orange-800 mt-2 lg:mt-0">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
                                            </svg>
                                            Public
                                        </span>
                                    @endif
                                </div>
                                
                                <!-- Description -->
                                <p class="text-gray-600 mb-6 leading-relaxed">
                                    {{ Str::limit(strip_tags($practice->description), 250) }}
                                </p>
                                
                                <!-- Actions and Info -->
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        @auth
                                            @if($practice->access_level === 'members_only' && !auth()->check())
                                                <a href="{{ route('login') }}" class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-xl font-semibold hover:bg-yellow-200 transition-colors">
                                                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                                    </svg>
                                                    Login to View
                                                </a>
                                            @else
                                                <a href="{{ route('resources.show', $practice) }}" class="bg-orange-600 text-white px-6 py-2 rounded-xl font-semibold hover:bg-orange-700 transition-colors">
                                                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    View Guide
                                                </a>
                                            @endif
                                        @else
                                            @if($practice->access_level === 'members_only')
                                                <a href="{{ route('login') }}" class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-xl font-semibold hover:bg-yellow-200 transition-colors">
                                                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                                    </svg>
                                                    Login to View
                                                </a>
                                            @else
                                                <a href="{{ route('resources.show', $practice) }}" class="bg-orange-600 text-white px-6 py-2 rounded-xl font-semibold hover:bg-orange-700 transition-colors">
                                                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    View Guide
                                                </a>
                                            @endif
                                        @endauth
                                        
                                        @if($practice->files && $practice->files->count() > 0)
                                            <span class="bg-gray-100 text-gray-700 px-4 py-2 rounded-xl text-sm font-semibold">
                                                <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                                {{ $practice->files->count() }} File(s)
                                            </span>
                                        @endif
                                    </div>
                                    
                                    @if($practice->author)
                                        <div class="text-sm text-gray-500">
                                            <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            {{ $practice->author }}
                                        </div>
                                    @endif
                                </div>
                            </article>
                        @empty
                            <div class="bg-orange-50 border border-orange-200 rounded-2xl p-8 text-center">
                                <svg class="w-16 h-16 text-orange-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">No best practices found</h3>
                                <p class="text-gray-600">Try adjusting your search criteria or check back later for new guides.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($resources->hasPages())
                        <div class="pagination-container">
                            {{ $resources->withQueryString()->links('vendor.pagination.custom') }}
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="sticky top-8 space-y-8">
                        <!-- Featured Best Practices -->
                        @if($featuredResources && $featuredResources->count() > 0)
                        <div class="feature-card p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-yellow-500 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                Featured Guides
                            </h3>
                            <div class="space-y-4">
                                @foreach($featuredResources as $featured)
                                    <div class="border-b border-orange-100 pb-4 last:border-b-0 last:pb-0">
                                        <h4 class="font-semibold text-gray-900 mb-1">
                                            <a href="{{ route('resources.show', $featured) }}" class="hover:text-orange-600 transition-colors">
                                                {{ Str::limit($featured->title, 60) }}
                                            </a>
                                        </h4>
                                        <p class="text-sm text-gray-500 mb-2">{{ $featured->organization?->name ?? 'General' }}</p>
                                        <p class="text-sm text-gray-600">{{ Str::limit(strip_tags($featured->description), 100) }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- About Best Practices -->
                        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-orange-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                About Best Practices
                            </h3>
                            <p class="text-gray-600 text-sm mb-4">Discover proven methodologies and strategies that enhance volunteer engagement and program effectiveness.</p>
                            <ul class="space-y-2 text-sm">
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 text-orange-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <div>
                                        <span class="font-semibold text-gray-900">Volunteer Management:</span>
                                        <span class="text-gray-600"> Recruitment and retention</span>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 text-orange-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <div>
                                        <span class="font-semibold text-gray-900">Program Design:</span>
                                        <span class="text-gray-600"> Effective program structure</span>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 text-orange-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <div>
                                        <span class="font-semibold text-gray-900">Community Engagement:</span>
                                        <span class="text-gray-600"> Building partnerships</span>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 text-orange-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <div>
                                        <span class="font-semibold text-gray-900">Impact Measurement:</span>
                                        <span class="text-gray-600"> Tracking and evaluation</span>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <!-- Quick Links -->
                        <div class="bg-gradient-to-r from-orange-50 to-orange-100 rounded-2xl p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Explore More</h3>
                            <div class="space-y-3">
                                <a href="{{ route('policies') }}" class="block w-full bg-white text-center px-4 py-3 rounded-xl font-semibold text-green-600 hover:bg-green-50 transition-colors">
                                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    View Policies
                                </a>
                                <a href="{{ route('reports') }}" class="block w-full bg-white text-center px-4 py-3 rounded-xl font-semibold text-blue-600 hover:bg-blue-50 transition-colors">
                                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    View Reports
                                </a>
                                <a href="{{ route('resources.index') }}" class="block w-full border-2 border-orange-600 text-orange-600 text-center px-4 py-3 rounded-xl font-semibold hover:bg-orange-600 hover:text-white transition-colors">
                                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                    All Resources
                                </a>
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