@extends('layouts.app')

@section('title', 'Policy Library - AU-VLP')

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
    
    .policy-card {
        transition: all 0.4s ease;
        border: 1px solid #e5e7eb;
        background: white;
    }
    
    .policy-card:hover {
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
    
    .pdf-preview {
        background: linear-gradient(135deg, #dc2626, #ef4444);
        color: white;
        border-radius: 12px;
        padding: 1rem;
        position: relative;
        overflow: hidden;
    }
    
    .pdf-preview::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        transform: rotate(45deg) translate(14px, -14px);
    }
    
    .organization-badge {
        background: linear-gradient(135deg, #0ea5e9, #3b82f6);
        color: white;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        display: inline-block;
    }
    
    .download-btn {
        background: linear-gradient(135deg, #059669, #16a34a);
        transition: all 0.3s ease;
    }
    
    .download-btn:hover {
        background: linear-gradient(135deg, #047857, #15803d);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(5, 150, 105, 0.4);
    }
    
    
    .no-results-illustration {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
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
                    Policy <span class="bg-gradient-to-r from-yellow-400 to-yellow-300 bg-clip-text text-transparent">Library</span>
                </h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto mb-8">
                    Access comprehensive policy documents, guidelines, and frameworks from across the African Union member states
                </p>
                
                <!-- Search Bar -->
                <div class="max-w-2xl mx-auto">
                    <form method="GET" action="{{ route('policies.index') }}" class="search-container">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Search policies by title, organization, or content..." 
                                   class="search-input block w-full pl-10 pr-3 py-4 border border-gray-300 rounded-2xl leading-5 bg-white/90 backdrop-blur-sm placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            
                            <!-- Preserve filters in search -->
                            @if(request('organization_id'))
                                <input type="hidden" name="organization_id" value="{{ request('organization_id') }}">
                            @endif
                            
                            @if(request('search'))
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <a href="{{ route('policies.index', array_filter(['organization_id' => request('organization_id')])) }}" 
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
                    
                    <!-- Organization Filter -->
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            Organizations
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('policies.index', array_filter(['search' => request('search')])) }}" 
                               class="filter-btn px-4 py-2 rounded-lg text-sm font-medium border {{ !request('organization_id') ? 'active' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50' }}">
                                All Organizations
                            </a>
                            @foreach($organizations as $organization)
                            <a href="{{ route('policies.index', array_filter(['search' => request('search'), 'organization_id' => $organization->id])) }}" 
                               class="filter-btn px-4 py-2 rounded-lg text-sm font-medium border {{ request('organization_id') == $organization->id ? 'active' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50' }}">
                                {{ Str::limit($organization->name, 25) }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Active Filters Summary -->
                @if(request('search') || request('organization_id'))
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <span class="font-medium">Active filters:</span>
                            @if(request('search'))
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-md text-xs">
                                    Search: "{{ request('search') }}"
                                </span>
                            @endif
                            @if(request('organization_id'))
                                @php
                                    $selectedOrganization = $organizations->firstWhere('id', request('organization_id'));
                                @endphp
                                @if($selectedOrganization)
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-md text-xs">
                                    Org: {{ Str::limit($selectedOrganization->name, 20) }}
                                </span>
                                @endif
                            @endif
                        </div>
                        <a href="{{ route('policies.index') }}" 
                           class="text-sm text-green-600 hover:text-green-700 font-medium">
                            Clear all filters
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Policies Content -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Results Summary -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">
                            @if(request('search'))
                                Search Results
                            @elseif(request('organization_id'))
                                Filtered Policies
                            @else
                                Policy Documents
                            @endif
                        </h2>
                        <p class="text-gray-600">
                            Showing {{ $policies->count() }} of {{ $policies->total() }} {{ Str::plural('policy', $policies->total()) }}
                        </p>
                    </div>
                    
                    <!-- Sort Options -->
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-600">Sort by:</span>
                        <select onchange="updateSort(this.value)" class="text-sm border border-gray-300 rounded-lg px-3 py-1 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Title A-Z</option>
                            <option value="organization" {{ request('sort') == 'organization' ? 'selected' : '' }}>Organization</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                        </select>
                    </div>
                </div>
            </div>

            @if($policies->count() > 0)
                <!-- Policies Grid -->
                <div class="grid lg:grid-cols-2 gap-8 mb-12">
                    @foreach($policies as $policy)
                    <article class="policy-card rounded-2xl shadow-lg overflow-hidden hover-scale animate-fade-in-up" 
                             style="animation-delay: {{ $loop->index * 0.1 }}s">
                        
                        <div class="p-6">
                            <!-- Header -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h2 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 hover:text-green-600 transition-colors">
                                        {{ $policy->title }}
                                    </h2>
                                    
                                    <!-- Organization Badge -->
                                    @if($policy->organization)
                                    <div class="mb-3">
                                        <span class="organization-badge">
                                            {{ $policy->organization->name }}
                                        </span>
                                        
                                        @if($policy->language)
                                        <span class="organization-badge ml-2" style="background: linear-gradient(135deg, #7c3aed, #8b5cf6);">
                                            {{ strtoupper($policy->language) }}
                                        </span>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                                
                                <!-- PDF Preview Icon -->
                                <div class="flex-shrink-0 ml-4">
                                    <div class="pdf-preview w-16 h-20 flex flex-col items-center justify-center">
                                        <svg class="w-8 h-8 mb-1" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20V9H13V4H6V20H18Z"/>
                                        </svg>
                                        <span class="text-xs font-semibold">PDF</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Description -->
                            <p class="text-gray-600 line-clamp-3 leading-relaxed mb-4">
                                {{ Str::limit($policy->description, 180) }}
                            </p>
                            
                            <!-- Metadata -->
                            <div class="flex items-center gap-4 mb-4 text-sm text-gray-500">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    Published {{ $policy->published_date ? $policy->published_date->format('M d, Y') : $policy->created_at->format('M d, Y') }}
                                </div>
                                
                                @if($policy->author)
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    {{ Str::limit($policy->author, 20) }}
                                </div>
                                @endif
                                
                                @if($policy->view_count)
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    {{ number_format($policy->view_count) }} views
                                </div>
                                @endif
                            </div>

                            <!-- Tags -->
                            @if($policy->tags && is_array($policy->tags) && count($policy->tags) > 0)
                            <div class="flex flex-wrap gap-1 mb-4">
                                @foreach(array_slice($policy->tags, 0, 3) as $tag)
                                <span class="inline-block bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full">
                                    {{ $tag }}
                                </span>
                                @endforeach
                                @if(count($policy->tags) > 3)
                                <span class="inline-block bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full">
                                    +{{ count($policy->tags) - 3 }} more
                                </span>
                                @endif
                            </div>
                            @endif
                        </div>
                        
                        <!-- Footer -->
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2 text-sm text-gray-500">
                                    @if($policy->download_count)
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        {{ number_format($policy->download_count) }} downloads
                                    </div>
                                    @endif
                                    
                                    @if($policy->access_level)
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                        {{ ucfirst($policy->access_level) }}
                                    </div>
                                    @endif
                                </div>
                                
                                <div class="flex items-center space-x-3">
                                    @if($policy->external_url)
                                        <!-- External URL Download Button -->
                                        <a href="{{ route('policies.download', $policy->id) }}" 
                                           class="download-btn inline-flex items-center text-white px-4 py-2 rounded-lg font-semibold transition-colors text-sm">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            Download
                                        </a>
                                    @else
                                        <span class="inline-flex items-center bg-gray-400 text-white px-4 py-2 rounded-lg font-semibold text-sm cursor-not-allowed">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                            </svg>
                                            No File Available
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($policies->hasPages())
                <div class="flex justify-center">
                    <div class="bg-white rounded-2xl shadow-lg p-4">
                        {{ $policies->appends(request()->query())->links('pagination::tailwind') }}
                    </div>
                </div>
                @endif

            @else
                <!-- No Results State -->
                <div class="text-center py-20">
                    <div class="no-results-illustration">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    
                    @if(request('search') || request('organization_id'))
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">No Policies Found</h3>
                        <p class="text-gray-600 max-w-md mx-auto mb-8">
                            We couldn't find any policies matching your filters. Try adjusting your search criteria or browse all policies.
                        </p>
                        <div class="space-y-4">
                            <a href="{{ route('policies.index') }}" 
                               class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors">
                                View All Policies
                            </a>
                        </div>
                    @else
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">No Policies Available</h3>
                        <p class="text-gray-600 max-w-md mx-auto mb-8">
                            Policy documents will be published here as they become available. Check back soon for updates.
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
                    Stay Updated on <span class="text-green-600">Policy Changes</span>
                </h2>
                <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                    Subscribe to receive notifications when new policy documents are published or existing ones are updated.
                </p>
                
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-4 justify-center max-w-lg mx-auto">
                    @csrf
                    <input type="hidden" name="interest" value="policies">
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
                    Get notified about new policy publications and important updates
                </p>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add staggered animation to policy cards
    const cards = document.querySelectorAll('.policy-card');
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

    // Download tracking
    const downloadButtons = document.querySelectorAll('a[href*="policies"][href*="download"]');
    downloadButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Track download analytics
            if (typeof gtag !== 'undefined') {
                gtag('event', 'file_download', {
                    'file_type': 'policy_pdf',
                    'file_url': this.href
                });
            }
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

// Filter functionality enhancements
function clearFilters() {
    window.location.href = '{{ route("policies.index") }}';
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