@extends('layouts.app')

@section('title', 'Volunteer Opportunities - AU-VLP')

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
    
    .opportunity-card {
        transition: all 0.4s ease;
        border: 1px solid #e5e7eb;
    }
    
    .opportunity-card:hover {
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        border-color: #16a34a;
        transform: translateY(-8px);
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
    
    .type-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        display: inline-block;
    }
    
    .urgent-badge {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.8; }
    }
    
    .deadline-progress {
        height: 4px;
        background: #e5e7eb;
        border-radius: 2px;
        overflow: hidden;
        position: relative;
    }
    
    .deadline-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #16a34a, #22c55e);
        transition: width 0.3s ease;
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
                    Find Your <span class="bg-gradient-to-r from-yellow-400 to-yellow-300 bg-clip-text text-transparent">Opportunity</span>
                </h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto mb-8">
                    Discover volunteer opportunities, internships, fellowships, and scholarships across Africa's 55 member states
                </p>
                
                <!-- Search Bar -->
                <div class="max-w-2xl mx-auto">
                    <form method="GET" action="{{ route('opportunities.public') }}" class="search-container">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Search opportunities by title, location, or keyword..." 
                                   class="search-input block w-full pl-10 pr-3 py-4 border border-gray-300 rounded-2xl leading-5 bg-white/90 backdrop-blur-sm placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            
                            <!-- Preserve filters in search -->
                            @if(request('category_id'))
                                <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                            @endif
                            @if(request('type'))
                                <input type="hidden" name="type" value="{{ request('type') }}">
                            @endif
                            
                            @if(request('search'))
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <a href="{{ route('opportunities.public', array_filter(['category_id' => request('category_id'), 'type' => request('type')])) }}" 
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
                            <a href="{{ route('opportunities.public', array_filter(['search' => request('search')])) }}" 
                               class="filter-btn px-4 py-2 rounded-lg text-sm font-medium border {{ !request('category_id') ? 'active' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50' }}">
                                All Categories
                            </a>
                            @foreach($categories as $category)
                            <a href="{{ route('opportunities.public', array_filter(['search' => request('search'), 'category_id' => $category->id])) }}" 
                               class="filter-btn px-4 py-2 rounded-lg text-sm font-medium border {{ request('category_id') == $category->id ? 'active' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50' }}">
                                {{ $category->name }}
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Location & Remote Filter -->
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            Location
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('opportunities.public', array_filter(['search' => request('search'), 'category_id' => request('category_id')])) }}" 
                               class="filter-btn px-4 py-2 rounded-lg text-sm font-medium border {{ !request('remote') ? 'active' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50' }}">
                                All Locations
                            </a>
                            
                            <a href="{{ route('opportunities.public', array_filter(['search' => request('search'), 'category_id' => request('category_id'), 'remote' => '1'])) }}" 
                               class="filter-btn px-4 py-2 rounded-lg text-sm font-medium border {{ request('remote') == '1' ? 'active' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50' }}">
                                Remote Only
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Active Filters Summary -->
                @if(request('search') || request('category_id') || request('remote'))
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <span class="font-medium">Active filters:</span>
                            @if(request('search'))
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-md text-xs">
                                    Search: "{{ request('search') }}"
                                </span>
                            @endif
                            @if(request('category_id'))
                                @php
                                    $selectedCategory = $categories->firstWhere('id', request('category_id'));
                                @endphp
                                @if($selectedCategory)
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-md text-xs">
                                    Category: {{ $selectedCategory->name }}
                                </span>
                                @endif
                            @endif
                            @if(request('remote'))
                                <span class="bg-teal-100 text-teal-800 px-2 py-1 rounded-md text-xs">
                                    Remote Only
                                </span>
                            @endif
                        </div>
                        <a href="{{ route('opportunities.public') }}" 
                           class="text-sm text-green-600 hover:text-green-700 font-medium">
                            Clear all filters
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Opportunities Content -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Results Summary -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">
                            @if(request('search'))
                                Search Results
                            @elseif(request('category_id') || request('type'))
                                Filtered Opportunities
                            @else
                                Available Opportunities
                            @endif
                        </h2>
                        <p class="text-gray-600">
                            Showing {{ $opportunities->count() }} of {{ $opportunities->total() }} {{ Str::plural('opportunity', $opportunities->total()) }}
                        </p>
                    </div>
                    
                    <!-- Sort Options -->
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-600">Sort by:</span>
                        <select onchange="updateSort(this.value)" class="text-sm border border-gray-300 rounded-lg px-3 py-1 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="deadline" {{ request('sort', 'deadline') == 'deadline' ? 'selected' : '' }}>Deadline</option>
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Featured</option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                        </select>
                    </div>
                </div>
            </div>

            @if($opportunities->count() > 0)
                <!-- Opportunities Grid -->
                <div class="grid lg:grid-cols-2 gap-8 mb-12">
                    @foreach($opportunities as $opportunity)
                    <article class="opportunity-card bg-white rounded-2xl shadow-lg overflow-hidden hover-scale animate-fade-in-up" 
                             style="animation-delay: {{ $loop->index * 0.1 }}s">
                        
                        <!-- Header -->
                        <div class="p-6 pb-4">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <!-- Type Badge -->
                                    <div class="mb-3">
                                        @php
                                            $typeBadges = [
                                                'volunteer' => 'bg-blue-100 text-blue-800',
                                                'internship' => 'bg-purple-100 text-purple-800',
                                                'fellowship' => 'bg-yellow-100 text-yellow-800',
                                                'scholarship' => 'bg-indigo-100 text-indigo-800',
                                                'job' => 'bg-green-100 text-green-800',
                                                'grant' => 'bg-pink-100 text-pink-800'
                                            ];
                                            $badgeClass = $typeBadges[$opportunity->type] ?? 'bg-gray-100 text-gray-800';
                                        @endphp
                                        <span class="type-badge {{ $badgeClass }}">
                                            {{ ucfirst($opportunity->type) }}
                                        </span>
                                        
                                        @if($opportunity->getDaysUntilDeadline() <= 7)
                                        <span class="type-badge urgent-badge ml-2">
                                            Urgent
                                        </span>
                                        @endif
                                        
                                        @if($opportunity->remote_allowed)
                                        <span class="type-badge bg-teal-100 text-teal-800 ml-2">
                                            Remote OK
                                        </span>
                                        @endif
                                    </div>
                                    
                                    <h2 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 hover:text-green-600 transition-colors">
                                        <a href="{{ route('opportunities.public.show', $opportunity->slug) }}">
                                            {{ $opportunity->title }}
                                        </a>
                                    </h2>
                                </div>
                                
                                @if($opportunity->organization)
                                <div class="flex-shrink-0 ml-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-green-100 to-green-200 rounded-lg flex items-center justify-center">
                                        <span class="text-green-700 font-bold text-sm">
                                            {{ strtoupper(substr($opportunity->organization->name, 0, 2)) }}
                                        </span>
                                    </div>
                                </div>
                                @endif
                            </div>
                            
                            <!-- Organization and Location -->
                            <div class="flex items-center gap-4 mb-4 text-sm text-gray-600">
                                @if($opportunity->organization)
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    {{ Str::limit($opportunity->organization->name, 30) }}
                                </div>
                                @endif
                                
                                @if($opportunity->location)
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    {{ $opportunity->location }}
                                </div>
                                @endif
                            </div>
                            
                            <p class="text-gray-600 line-clamp-3 leading-relaxed mb-4">
                                {{ Str::limit($opportunity->description, 200) }}
                            </p>
                            
                            <!-- Key Details -->
                            <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
                                @if($opportunity->duration)
                                <div>
                                    <span class="text-gray-500">Duration:</span>
                                    <span class="font-medium text-gray-900 ml-1">{{ $opportunity->duration }}</span>
                                </div>
                                @endif
                                
                                @if($opportunity->experience_level)
                                <div>
                                    <span class="text-gray-500">Level:</span>
                                    <span class="font-medium text-gray-900 ml-1">{{ ucfirst($opportunity->experience_level) }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Footer -->
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                            <!-- Deadline Progress -->
                            @php
                                $daysLeft = $opportunity->getDaysUntilDeadline();
                                $totalDays = 30; // Assuming 30 days from posting
                                $progressPercent = max(0, min(100, (($totalDays - $daysLeft) / $totalDays) * 100));
                            @endphp
                            
                            <div class="flex items-center justify-between mb-3">
                                <div class="text-sm">
                                    <span class="text-gray-600">Deadline:</span>
                                    <span class="font-semibold {{ $daysLeft <= 7 ? 'text-red-600' : 'text-gray-900' }}">
                                        {{ $opportunity->application_deadline->format('M d, Y') }}
                                    </span>
                                </div>
                                
                                <div class="text-sm">
                                    @php $daysLeft = round($opportunity->getDaysUntilDeadline()); @endphp
                                    @if($daysLeft >= 0)
                                        <span class="{{ $daysLeft <= 7 ? 'text-red-600 font-semibold' : 'text-gray-600' }}">
                                            {{ $daysLeft }} {{ Str::plural('day', $daysLeft) }} left
                                        </span>
                                    @else
                                        <span class="text-red-600 font-semibold">Expired</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="deadline-progress mb-4">
                                <div class="deadline-progress-bar" style="width: {{ $progressPercent }}%"></div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4 text-sm text-gray-500">
                                    @if($opportunity->views_count)
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        {{ number_format($opportunity->views_count) }}
                                    </div>
                                    @endif
                                    
                                    @if($opportunity->max_applicants)
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        {{ $opportunity->current_applicants }}/{{ $opportunity->max_applicants }}
                                    </div>
                                    @endif
                                </div>
                                
                                <div class="flex items-center space-x-3">
                                    <a href="{{ route('opportunities.public.show', $opportunity->slug) }}" 
                                       class="inline-flex items-center text-green-600 font-semibold hover:text-green-700 transition-colors text-sm group">
                                        View Details
                                        <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                        </svg>
                                    </a>
                                    
                                    @if($opportunity->isAcceptingApplications())
                                    <a href="{{ route('opportunities.apply', $opportunity->slug) }}" 
                                       class="inline-flex items-center bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 transition-colors text-sm">
                                        Apply Now
                                    </a>
                                    @else
                                    <span class="inline-flex items-center bg-gray-400 text-white px-4 py-2 rounded-lg font-semibold text-sm cursor-not-allowed">
                                        @if($opportunity->isExpired())
                                            Expired
                                        @elseif($opportunity->isFull())
                                            Full
                                        @else
                                            Closed
                                        @endif
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($opportunities->hasPages())
                <div class="flex justify-center">
                    <div class="bg-white rounded-2xl shadow-lg p-4">
                        {{ $opportunities->appends(request()->query())->links('pagination::tailwind') }}
                    </div>
                </div>
                @endif

            @else
                <!-- No Results State -->
                <div class="text-center py-20">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0H8m8 0v2a2 2 0 01-2 2H10a2 2 0 01-2-2V6"/>
                        </svg>
                    </div>
                    
                    @if(request('search') || request('category_id') || request('type'))
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">No Opportunities Found</h3>
                        <p class="text-gray-600 max-w-md mx-auto mb-8">
                            We couldn't find any opportunities matching your filters. Try adjusting your search criteria or browse all opportunities.
                        </p>
                        <div class="space-y-4">
                            <a href="{{ route('opportunities.public') }}" 
                               class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors">
                                View All Opportunities
                            </a>
                        </div>
                    @else
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">No Opportunities Available</h3>
                        <p class="text-gray-600 max-w-md mx-auto mb-8">
                            New opportunities will be posted here regularly. Check back soon or subscribe to our newsletter for updates.
                        </p>
                        @guest
                        <a href="{{ route('registration.volunteer.start') }}" 
                           class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors">
                            Join AU-VLP
                        </a>
                        @else
                        <a href="{{ route('home') }}" 
                           class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors">
                            Back to Home
                        </a>
                        @endguest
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
                    Never Miss an <span class="text-green-600">Opportunity</span>
                </h2>
                <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                    Subscribe to our newsletter and get notified about new volunteer opportunities, internships, scholarships, and fellowships across Africa.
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
                
                <p class="text-sm text-gray-500 mt-4">
                    Get weekly updates on new opportunities tailored to your interests
                </p>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add staggered animation to opportunity cards
    const cards = document.querySelectorAll('.opportunity-card');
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

    // Update deadline progress bars
    updateDeadlineProgress();
    
    // Auto-refresh deadline progress every minute
    setInterval(updateDeadlineProgress, 60000);
});

// Sort functionality
function updateSort(sortValue) {
    const url = new URL(window.location);
    url.searchParams.set('sort', sortValue);
    url.searchParams.delete('page'); // Reset to first page when sorting
    window.location.href = url.toString();
}

// Update deadline progress bars
function updateDeadlineProgress() {
    const progressBars = document.querySelectorAll('.deadline-progress-bar');
    progressBars.forEach(bar => {
        const card = bar.closest('.opportunity-card');
        if (card) {
            // This would need actual deadline data to calculate real progress
            // For now, the progress is calculated server-side in PHP
        }
    });
}

// Filter functionality enhancements
function clearFilters() {
    window.location.href = '{{ route("opportunities.public") }}';
}

// Add hover effects for better UX
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn:not(.active)');
    filterButtons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.borderColor = '#16a34a';
            this.style.color = '#16a34a';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.borderColor = '#e5e7eb';
            this.style.color = '#374151';
        });
    });
});
</script>
@endpush
@endsection