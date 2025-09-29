@extends('layouts.app')

@section('title', 'Organizations - AU-VLP')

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
    
    .organization-row {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .organization-row:hover {
        transform: translateX(4px);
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
    
    .engagement-badge {
        font-size: 0.7rem;
        font-weight: 500;
        padding: 0.2rem 0.5rem;
        border-radius: 9999px;
        display: inline-block;
        background: #f3f4f6;
        color: #6b7280;
    }
    
    .stats-item {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        color: #6b7280;
        font-size: 0.75rem;
    }
    
    /* Organization Status Styles */
    .grayscale {
        filter: grayscale(100%);
    }
    
    .organization-row.inactive {
        background-color: #f9fafb;
        opacity: 0.8;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.5rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .status-inactive {
        background-color: #fee2e2;
        color: #dc2626;
    }
    
    .status-unverified {
        background-color: #fef3c7;
        color: #d97706;
    }
    
    .status-verified {
        background-color: #dbeafe;
        color: #2563eb;
    }
    
    /* Pagination Styles */
    .pagination-container {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        border: 1px solid #f3f4f6;
    }
    
    .pagination-button {
        transition: all 0.2s ease;
        border: 1px solid #d1d5db;
        background: white;
        color: #374151;
    }
    
    .pagination-button:hover {
        background: #f0fdf4;
        border-color: #16a34a;
        color: #16a34a;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px -2px rgba(22, 163, 74, 0.1);
    }
    
    .pagination-current {
        background: #16a34a;
        border-color: #16a34a;
        color: white;
        box-shadow: 0 4px 8px -2px rgba(22, 163, 74, 0.3);
    }
    
    .pagination-disabled {
        background: #f9fafb;
        color: #9ca3af;
        cursor: not-allowed;
    }
    
    /* Mobile Responsive */
    @media (max-width: 768px) {
        .filter-card {
            padding: 1rem;
            margin: 0 0.5rem;
        }
        
        .filter-card .grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .filter-card .flex {
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .organization-row {
            padding: 1rem;
        }
        
        .organization-row .space-x-4 {
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }
        
        .organization-row .w-12 {
            margin-bottom: 0.5rem;
        }
        
        .organization-row .ml-16 {
            margin-left: 0;
            margin-top: 0.75rem;
        }
        
        .pagination-container {
            margin: 0 0.5rem;
        }
        
        .pagination-container .flex {
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .pagination-container .space-x-1 {
            justify-content: center;
        }
    }
    
    @media (max-width: 640px) {
        .filter-card {
            border-radius: 0.75rem;
            margin: 0 0.25rem;
        }
        
        .organization-row {
            padding: 0.5rem;
            text-align: center;
        }
        
        .organization-row .ml-16 {
            margin-left: 0;
            margin-top: 0.5rem;
        }
        
        .organization-row .space-x-4 {
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            space: 0;
        }
        
        .organization-row .w-12 {
            align-self: center;
        }
        
        .organization-row .actions {
            margin-left: 0;
            justify-content: center;
        }
        
        .organization-row .flex-1 {
            text-align: center;
        }
        
        .organization-row .space-x-3 {
            justify-content: center;
        }
        
        .organization-row .gap-3 {
            gap: 0.5rem;
        }
        
        .pagination-container {
            margin: 0;
        }
    }
</style>
@endpush

@section('content')
@php
    $currentLocale = session('locale', config('app.locale'));
    app()->setLocale($currentLocale);
@endphp
<div class="font-inter">
    <!-- Hero Section -->
    <section class="gradient-bg py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-4 lg:px-4 text-center">
            <div class="animate-fade-in-up">
                <h1 class="text-3xl md:text-4xl font-bold text-white mb-6">
                    {{ __('common.partner_organizations') }}
                </h1>
                <p class="text-xl text-gray-200 max-w-3xl mx-auto mb-8">
                    {{ __('common.discover_organizations_desc') }}
                </p>
                
                <!-- Search Bar -->
                <div class="max-w-2xl mx-auto">
                    <form method="GET" action="{{ route('organizations.public') }}" class="search-container">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="{{ __('common.search_organizations_placeholder') }}" 
                                   class="search-input block w-full pl-10 pr-3 py-4 border border-gray-300 rounded-2xl leading-5 bg-white/90 backdrop-blur-sm placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            
                            <!-- Preserve filters in search -->
                            @if(request('category_id'))
                                <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                            @endif
                            @if(request('country_id'))
                                <input type="hidden" name="country_id" value="{{ request('country_id') }}">
                            @endif
                            @if(request('institution_type_id'))
                                <input type="hidden" name="institution_type_id" value="{{ request('institution_type_id') }}">
                            @endif
                            @if(request('engagement_area_id'))
                                <input type="hidden" name="engagement_area_id" value="{{ request('engagement_area_id') }}">
                            @endif
                            
                            @if(request('search'))
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <a href="{{ route('organizations.public', array_filter(request()->except('search'))) }}" 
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
    <section class="py-4 bg-gray-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="filter-card rounded-xl p-4 shadow-lg">
                <div class="grid lg:grid-cols-4 gap-4">
                    
                    <!-- Categories Filter -->
                    <div class="lg:col-span-2">
                        <h3 class="text-xs font-semibold text-gray-900 mb-2 flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a2 2 0 012-2z"/>
                            </svg>
                            {{ __('common.categories') }}
                        </h3>
                        <div class="flex flex-wrap gap-1">
                            <a href="{{ route('organizations.public', array_filter(array_merge(request()->except('category_id'), ['page' => null]))) }}" 
                               class="filter-btn px-3 py-1 rounded-full text-xs font-medium border {{ !request('category_id') ? 'active' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50' }}">
                                {{ __('common.all') }}
                            </a>
                            @foreach($categories as $category)
                            <a href="{{ route('organizations.public', array_filter(array_merge(request()->all(), ['category_id' => $category->id, 'page' => null]))) }}" 
                               class="filter-btn px-3 py-1 rounded-full text-xs font-medium border {{ request('category_id') == $category->id ? 'active' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50' }}">
                                {{ $category->name }}
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Countries and Sort Filters -->
                    <div class="flex gap-4">
                        <!-- Countries Filter -->
                        <div class="flex-1">
                            <h3 class="text-xs font-semibold text-gray-900 mb-2 flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                {{ __('common.country') }}
                            </h3>
                            <div class="flex items-center space-x-2">
                                <select onchange="updateCountryFilter(this.value)" class="flex-1 border border-gray-300 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                    <option value="">{{ __('common.all_countries') }}</option>
                                    @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ request('country_id') == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                    @endforeach
                                </select>
                                
                                @if(request('country_id'))
                                <button onclick="clearCountryFilter()" 
                                        class="px-2 py-1.5 text-gray-400 hover:text-gray-600 transition-colors"
                                        title="Clear country filter">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Sort Filter -->
                        <div class="flex-1">
                            <h3 class="text-xs font-semibold text-gray-900 mb-2 flex items-center">
                                <svg class="w-20 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"/>
                                </svg>
                                {{ __('common.sort') }}
                            </h3>
                            <select onchange="updateSort(this.value)" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-green-500">
                                @if(!request('sort'))
                                <option value="" disabled selected>{{ __('common.select_sort_order') }}</option>
                                @endif
                                <option value="name" {{ request('sort', 'name') == 'name' ? 'selected' : '' }}>{{ __('common.name_a_z') }}</option>
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>{{ __('common.newest_first') }}</option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>{{ __('common.oldest_first') }}</option>
                                <option value="members" {{ request('sort') == 'members' ? 'selected' : '' }}>{{ __('common.most_members') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Active Filters Summary -->
                @if(request('search') || request('category_id') || request('country_id') || request('institution_type_id') || request('engagement_area_id'))
                <div class="mt-3 pt-3 border-t border-gray-200 lg:col-span-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-xs text-gray-600">
                            <span class="font-medium">{{ __('common.active_filters') }}</span>
                            @if(request('search'))
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">
                                    "{{ Str::limit(request('search'), 20) }}"
                                </span>
                            @endif
                            @if(request('category_id'))
                                @php
                                    $selectedCategory = $categories->firstWhere('id', request('category_id'));
                                @endphp
                                @if($selectedCategory)
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">
                                    {{ $selectedCategory->name }}
                                </span>
                                @endif
                            @endif
                            @if(request('country_id'))
                                @php
                                    $selectedCountry = $countries->firstWhere('id', request('country_id'));
                                @endphp
                                @if($selectedCountry)
                                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs">
                                    {{ $selectedCountry->name }}
                                </span>
                                @endif
                            @endif
                        </div>
                        <a href="{{ route('organizations.public') }}" 
                           class="text-xs text-green-600 hover:text-green-700 font-medium">
                            {{ __('common.clear_all') }}
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Organizations Content -->
    <section class="py-8 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Results Summary -->
            <div class="mb-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 mb-1">
                            @if(request('search'))
                                {{ __('common.search_results') }}
                            @elseif(request()->hasAny(['category_id', 'country_id', 'institution_type_id', 'engagement_area_id']))
                                {{ __('common.filtered_organizations') }}
                            @else
                                {{ __('common.partner_organizations') }}
                            @endif
                        </h2>
                        <p class="text-gray-600 text-sm">
                            {{ $organizations->count() }} {{ __('common.of') }} {{ $organizations->total() }} {{ $organizations->total() == 1 ? __('common.organization') : __('common.organizations') }}
                        </p>
                    </div>
                </div>
            </div>

            @if($organizations->count() > 0)
                <!-- Organizations List -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                    <div class="divide-y divide-gray-100">
                        @foreach($organizations as $organization)
                        <div class="organization-row p-4 {{ $organization->isActive() ? 'hover:bg-gray-50' : 'bg-gray-50 opacity-75' }} transition-colors animate-fade-in-up" 
                             style="animation-delay: {{ $loop->index * 0.05 }}s">
                            <div class="flex items-start space-x-4 md:space-x-4 sm:space-x-0">
                                <!-- Logo -->
                                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0 {{ !$organization->isActive() ? 'grayscale' : '' }}">
                                    @if($organization->logo)
                                        <img src="{{ $organization->getLogoUrl() }}" alt="{{ $organization->name }}" class="w-8 h-8 object-contain {{ !$organization->isActive() ? 'opacity-60' : '' }}">
                                    @else
                                        <span class="{{ $organization->isActive() ? 'text-green-700' : 'text-gray-500' }} font-bold text-sm">
                                            {{ strtoupper(substr($organization->name, 0, 2)) }}
                                        </span>
                                    @endif
                                </div>
                                
                                <!-- Main Content -->
                                <div class="flex-1 min-w-0">
                                    <!-- Content Container -->
                                    <div class="w-full">
                                        <!-- Name and Status -->
                                        <div class="flex items-center space-x-3 mb-1 md:space-x-3 sm:space-x-2 sm:flex-col sm:items-start md:items-center lg:items-start">
                                            <h3 class="text-lg font-semibold {{ $organization->isActive() ? 'text-gray-900' : 'text-gray-500' }} line-clamp-1">
                                                {{ $organization->name }}
                                            </h3>
                                            
                                            <!-- Status Badges -->
                                            <div class="flex items-center space-x-2">
                                                @if($organization->is_verified)
                                                <div class="flex-shrink-0" title="Verified Organization">
                                                    <div class="bg-blue-500 text-white p-1 rounded-full">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M12 2L13.09 8.26L22 9L17 14L18.18 23L12 19.77L5.82 23L7 14L2 9L10.91 8.26L12 2Z"/>
                                                        </svg>
                                                    </div>
                                                </div>
                                                @else
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800" title="Unverified Organization">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.728-.833-2.598 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                                    </svg>
                                                    {{ __('common.unverified') }}
                                                </span>
                                                @endif
                                                
                                                @if(!$organization->isActive())
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800" title="Inactive Organization">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"/>
                                                    </svg>
                                                    {{ __('common.inactive') }}
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <!-- Category and Location -->
                                        <div class="flex flex-wrap items-center gap-3 mb-2">
                                            @if($organization->category)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                {{ $organization->category->name }}
                                            </span>
                                            @endif
                                            
                                            @if($organization->country || $organization->city)
                                            <div class="flex items-center text-gray-500 text-sm">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                </svg>
                                                {{ collect([$organization->city?->name, $organization->country?->name])->filter()->join(', ') }}
                                            </div>
                                            @endif
                                        </div>
                                        
                                        <!-- Description -->
                                        @if($organization->description)
                                        <p class="text-gray-600 text-sm line-clamp-2 leading-relaxed mb-2 w-full">
                                            {{ Str::limit($organization->description, 120) }}
                                        </p>
                                        @endif
                                        
                                        <!-- Stats Row -->
                                        <div class="flex flex-wrap items-center gap-4 text-xs text-gray-500 mb-3">
                                            @if($organization->getActiveMembersCount() > 0)
                                            <div class="flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                </svg>
                                                {{ number_format($organization->getActiveMembersCount()) }} {{ __('common.members') }}
                                            </div>
                                            @endif
                                            
                                            @if($organization->established_year)
                                            <div class="flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                                {{ __('common.since') }} {{ $organization->established_year }}
                                            </div>
                                            @endif
                                            
                                            @if($organization->getTotalVolunteersCount() > 0)
                                            <div class="flex items-center">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                                </svg>
                                                {{ number_format($organization->getTotalVolunteersCount()) }} {{ __('common.volunteers') }}
                                            </div>
                                            @endif
                                        </div>
                                        
                                        <!-- Actions - Full Width on Mobile -->
                                        <div class="flex items-center justify-end space-x-2 md:justify-end sm:justify-center">
                                            @if($organization->isActive())
                                                @if($organization->website)
                                                <a href="{{ $organization->website }}" target="_blank" rel="noopener noreferrer"
                                                   class="text-gray-400 hover:text-gray-600 transition-colors p-1"
                                                   title="Visit website">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                    </svg>
                                                </a>
                                                @endif
                                                
                                                <a href="{{ route('organizations.public.show', $organization) }}" 
                                                   class="inline-flex items-center {{ $organization->is_verified ? 'bg-green-600 hover:bg-green-700' : 'bg-yellow-600 hover:bg-yellow-700' }} text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                                    {{ __('common.view_details') }}
                                                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                                    </svg>
                                                </a>
                                            @else
                                                <span class="inline-flex items-center bg-gray-400 text-white px-4 py-2 rounded-lg text-sm font-medium cursor-not-allowed opacity-60">
                                                    {{ __('common.organization_inactive') }}
                                                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"/>
                                                    </svg>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Engagement Areas -->
                            @if($organization->engagementAreas->count() > 0)
                            <div class="mt-3 ml-16 sm:ml-0 sm:text-center md:ml-16 md:text-left">
                                <div class="flex flex-wrap gap-1 sm:justify-center md:justify-start">
                                    @foreach($organization->engagementAreas->take(5) as $area)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                        {{ $area->name }}
                                    </span>
                                    @endforeach
                                    @if($organization->engagementAreas->count() > 5)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                        +{{ $organization->engagementAreas->count() - 5 }}
                                    </span>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Pagination -->
                @if($organizations->hasPages())
                <div class="flex justify-center">
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4">
                        <div class="flex items-center justify-center gap-6">
                            <!-- Previous Button -->
                            @if($organizations->onFirstPage())
                                <span class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    {{ __('common.previous') }}
                                </span>
                            @else
                                <a href="{{ $organizations->previousPageUrl() }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:border-green-500 hover:text-green-600 transition-all duration-200">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    {{ __('common.previous') }}
                                </a>
                            @endif
                            
                            <!-- Page Numbers -->
                            <div class="flex items-center space-x-1">
                                @php
                                    $start = max(1, $organizations->currentPage() - 2);
                                    $end = min($organizations->lastPage(), $organizations->currentPage() + 2);
                                @endphp
                                
                                @if($start > 1)
                                    <a href="{{ $organizations->url(1) }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-green-50 hover:border-green-500 hover:text-green-600 transition-all duration-200">
                                        1
                                    </a>
                                    @if($start > 2)
                                        <span class="px-2 py-2 text-sm text-gray-500">...</span>
                                    @endif
                                @endif
                                
                                @for($i = $start; $i <= $end; $i++)
                                    @if($i == $organizations->currentPage())
                                        <span class="px-3 py-2 text-sm font-medium text-white bg-green-600 border border-green-600 rounded-lg shadow-sm">
                                            {{ $i }}
                                        </span>
                                    @else
                                        <a href="{{ $organizations->url($i) }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-green-50 hover:border-green-500 hover:text-green-600 transition-all duration-200">
                                            {{ $i }}
                                        </a>
                                    @endif
                                @endfor
                                
                                @if($end < $organizations->lastPage())
                                    @if($end < $organizations->lastPage() - 1)
                                        <span class="px-2 py-2 text-sm text-gray-500">...</span>
                                    @endif
                                    <a href="{{ $organizations->url($organizations->lastPage()) }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-green-50 hover:border-green-500 hover:text-green-600 transition-all duration-200">
                                        {{ $organizations->lastPage() }}
                                    </a>
                                @endif
                            </div>
                            
                            <!-- Next Button -->
                            @if($organizations->hasMorePages())
                                <a href="{{ $organizations->nextPageUrl() }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:border-green-500 hover:text-green-600 transition-all duration-200">
                                    {{ __('common.next') }}
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            @else
                                <span class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                    {{ __('common.next') }}
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </span>
                            @endif
                        </div>
                        
                        <!-- Page Info -->
                        <div class="mt-3 pt-3 border-t border-gray-100">
                            <p class="text-sm text-gray-600 text-center">
                                {{ __('common.showing') }} {{ $organizations->firstItem() }} {{ __('common.to') }} {{ $organizations->lastItem() }} {{ __('common.of') }} {{ $organizations->total() }} {{ __('common.results') }}
                            </p>
                        </div>
                    </div>
                </div>
                @endif

            @else
                <!-- No Results State -->
                <div class="text-center py-20">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    
                    @if(request()->hasAny(['search', 'category_id', 'country_id', 'institution_type_id', 'engagement_area_id']))
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ __('common.no_organizations_found') }}</h3>
                        <p class="text-gray-600 max-w-md mx-auto mb-8">
                            {{ __('common.no_organizations_found_desc') }}
                        </p>
                        <div class="space-y-4">
                            <a href="{{ route('organizations.public') }}" 
                               class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors">
                                {{ __('common.view_all_organizations') }}
                            </a>
                        </div>
                    @else
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ __('common.no_organizations_available') }}</h3>
                        <p class="text-gray-600 max-w-md mx-auto mb-8">
                            {{ __('common.no_organizations_available_desc') }}
                        </p>
                        <a href="{{ route('home') }}" 
                           class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors">
                            {{ __('common.back_to_home') }}
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-8 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-2xl p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-3">
                    {{ __('common.connect_with_african_organizations') }}
                </h2>
                <p class="text-gray-600 mb-6 max-w-2xl mx-auto">
                    {{ __('common.newsletter_organizations_desc') }}
                </p>
                
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-4 justify-center max-w-lg mx-auto">
                    @csrf
                    <input type="email" 
                           name="email" 
                           placeholder="{{ __('common.enter_your_email_address') }}" 
                           required
                           class="flex-1 px-6 py-3 border border-green-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <button type="submit" 
                            class="bg-green-600 text-white px-8 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors whitespace-nowrap">
                        {{ __('common.subscribe_now') }}
                    </button>
                </form>
                
                <p class="text-xs text-gray-500 mt-3">
                    {{ str_replace('{count}', $organizations->total(), __('common.join_organizations_footer')) }}
                </p>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add staggered animation to organization cards
    const cards = document.querySelectorAll('.organization-card');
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

// Country filter functionality
function updateCountryFilter(countryId) {
    const url = new URL(window.location);
    if (countryId) {
        url.searchParams.set('country_id', countryId);
    } else {
        url.searchParams.delete('country_id');
    }
    url.searchParams.delete('page'); // Reset to first page when filtering
    window.location.href = url.toString();
}

function clearCountryFilter() {
    const url = new URL(window.location);
    url.searchParams.delete('country_id');
    url.searchParams.delete('page');
    window.location.href = url.toString();
}

// Filter functionality enhancements
function clearFilters() {
    window.location.href = '{{ route("organizations.public") }}';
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