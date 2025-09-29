@extends('layouts.app')

@php
    $currentLocale = session('locale', config('app.locale'));
    if ($currentLocale !== 'en') {
        app()->setLocale($currentLocale);
    }
@endphp

@section('title', __('common.organizations_map_title'))

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .font-inter { font-family: 'Inter', sans-serif; }
    
    /* Main container layout */
    .map-container {
        display: flex;
        position: relative;
        height: calc(100vh - 90px);
        min-height: 500px;
    }
    
    /* Map Container */
    #map {
        height: 100%;
        width: 100%;
        position: relative;
        flex: 1;
    }
    
    /* Map Section */
    .map-section {
        flex: 1;
        position: relative;
        min-width: 0;
    }
    
    /* Filter Chips */
    .filter-chip {
        background: white;
        border: 1px solid #e5e7eb;
        color: #374151;
        padding: 0.375rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.8rem;
        font-weight: 500;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .filter-chip.active {
        background: #16a34a;
        color: white;
        border-color: #16a34a;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
    }
    
    .filter-chip:hover:not(.active) {
        background: #f9fafb;
        border-color: #16a34a;
    }
    
    /* Search Box */
    .search-container {
        position: relative;
        min-width: 250px;
    }
    
    .search-input {
        width: 100%;
        padding: 0.625rem 1rem 0.625rem 2.75rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        background: white;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #16a34a;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1);
    }
    
    /* Results Panel */
    .results-panel {
        width: 350px;
        max-width: 85vw;
        height: 100%;
        background: white;
        border-right: 1px solid #e5e7eb;
        overflow-y: auto;
        transition: transform 0.3s ease;
        position: relative;
        z-index: 10;
        flex-shrink: 0;
    }
    
    .results-panel.collapsed {
        transform: translateX(-100%);
        margin-right: -350px;
    }
    
    .organization-card {
        padding: 0.75rem;
        border-bottom: 1px solid #f3f4f6;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .organization-card:hover {
        background: #f8fafc;
        transform: translateX(4px);
    }
    
    .organization-card.selected {
        background: #ecfdf5;
        border-left: 4px solid #16a34a;
    }
    
    /* Organization Badge */
    .org-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .org-badge.headquarters { background: #fef3c7; color: #92400e; }
    .org-badge.regional { background: #dbeafe; color: #1e40af; }
    .org-badge.subagency { background: #dcfce7; color: #166534; }
    .org-badge.partner { background: #f3e8ff; color: #7c3aed; }
    
    /* Modal */
    .modal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    
    .modal.active {
        opacity: 1;
        visibility: visible;
    }
    
    .modal-content {
        background: white;
        border-radius: 1rem;
        max-width: 600px;
        width: 90vw;
        max-height: 90vh;
        overflow-y: auto;
        transform: scale(0.9);
        transition: transform 0.3s ease;
    }
    
    .modal.active .modal-content {
        transform: scale(1);
    }
    
    /* Toggle Button */
    .toggle-panel {
        position: absolute;
        top: 50%;
        right: -40px;
        transform: translateY(-50%);
        z-index: 1000;
        background: white;
        border: 1px solid #e5e7eb;
        border-left: none;
        border-radius: 0 0.5rem 0.5rem 0;
        padding: 0.75rem 0.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 2px 0 8px rgba(0,0,0,0.1);
    }
    
    .results-panel.collapsed .toggle-panel {
        right: -40px;
    }
    
    .toggle-panel:hover {
        background: #f9fafb;
    }
    
    /* Loading States */
    .loading-skeleton {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
    }
    
    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
    
    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in {
        animation: fadeInUp 0.5s ease-out;
    }
    
    .stagger-1 { animation-delay: 0.1s; }
    .stagger-2 { animation-delay: 0.2s; }
    .stagger-3 { animation-delay: 0.3s; }
    
    /* Utility classes for text truncation */
    .line-clamp-1 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
    }
    
    .line-clamp-2 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .map-container {
            flex-direction: column;
            height: calc(100vh - 70px);
        }
        
        .results-panel {
            width: 100%;
            height: 35vh;
            position: fixed;
            bottom: 0;
            border-right: none;
            border-top: 1px solid #e5e7eb;
            border-radius: 1rem 1rem 0 0;
            z-index: 1000;
        }
        
        .results-panel.collapsed {
            transform: translateY(100%);
            margin-right: 0;
        }
        
        .map-section {
            height: 100%;
        }
        
        #map {
            height: 100%;
        }
        
        .toggle-panel {
            top: 1rem;
            right: 1rem;
            transform: none;
            border-radius: 0.5rem;
            border: 1px solid #e5e7eb;
        }
        
        .results-panel.collapsed .toggle-panel {
            right: 1rem;
        }
        
        .search-container {
            min-width: 200px;
        }
        
        .filter-chip {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
    }
</style>
@endpush

@section('content')
<div class="font-inter bg-gray-50 min-h-screen">
    <!-- Header with Filters -->
    <div class="bg-white border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-full px-4 sm:px-6 lg:px-8 py-2">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <!-- Filters and Search -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <!-- Category Filters -->
                    <div class="flex flex-wrap gap-1">
                        <a href="{{ route('organizations.map', array_filter(array_merge(request()->except('category_id'), ['page' => null]))) }}" 
                           class="filter-chip {{ !request('category_id') ? 'active' : '' }}">
                            {{ __('common.all_organizations') }}
                        </a>
                        @foreach($categories as $category)
                        <a href="{{ route('organizations.map', array_filter(array_merge(request()->all(), ['category_id' => $category->id, 'page' => null]))) }}" 
                           class="filter-chip {{ request('category_id') == $category->id ? 'active' : '' }}">
                            {{ $category->name }}
                        </a>
                        @endforeach
                    </div>
                    
                    <!-- Country Filter -->
                    <select id="countryFilter" onchange="updateCountryFilter(this.value)" class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="">{{ __('common.all_countries') }}</option>
                        @foreach($countries as $country)
                        <option value="{{ $country->id }}" {{ request('country_id') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                        @endforeach
                    </select>
                    
                    <!-- Search -->
                    <form method="GET" action="{{ route('organizations.map') }}" class="search-container">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" class="search-input" placeholder="{{ __('common.search_organizations') }}">
                        <!-- Preserve filter parameters -->
                        @if(request('category_id'))
                            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                        @endif
                        @if(request('country_id'))
                            <input type="hidden" name="country_id" value="{{ request('country_id') }}">
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

<!-- Map Container with proper flex layout -->
<div class="map-container">
    <!-- Results Panel -->
    <div id="resultsPanel" class="results-panel">
        <!-- Toggle Button -->
        <button id="togglePanel" class="toggle-panel">
            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        
        <!-- Panel Header -->
        <div class="p-3 border-b border-gray-200 bg-white sticky top-0">
            <div class="flex items-center justify-between">
                <h3 class="font-semibold text-gray-900">
                    Organizations (<span id="resultsCount">{{ $organizations->total() }}</span>)
                </h3>
                <button id="clearFilters" onclick="clearAllFilters()" class="text-sm text-green-600 hover:text-green-700 {{ request()->hasAny(['search', 'category_id', 'country_id']) ? '' : 'hidden' }}">
                    {{ __('common.clear_filters') }}
                </button>
            </div>
        </div>
        
        <!-- Organization List -->
        <div id="organizationsList" class="divide-y divide-gray-100">
            @foreach($organizations as $organization)
            <div class="organization-card animate-fade-in stagger-{{ ($loop->index % 3) + 1 }}" 
                 data-org-id="{{ $organization->id }}"
                 data-category="{{ $organization->organization_category_id ?? '' }}"
                 data-country="{{ $organization->country_id ?? '' }}"
                 data-name="{{ strtolower($organization->name) }}"
                 data-city="{{ strtolower($organization->city?->name ?? '') }}"
                 data-lat="{{ $organization->latitude }}"
                 data-lng="{{ $organization->longitude }}">
                
                <div class="flex items-start space-x-3">
                    <!-- Logo -->
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        @if($organization->logo)
                            <img src="{{ $organization->getLogoUrl() }}" class="w-8 h-8 object-contain">
                        @else
                            <span class="text-green-700 font-bold text-sm">
                                {{ strtoupper(substr($organization->name, 0, 2)) }}
                            </span>
                        @endif
                    </div>
                    
                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h4 class="text-sm font-semibold text-gray-900 line-clamp-1">
                                    {{ $organization->name }}
                                </h4>
                                
                                @if($organization->category)
                                <span class="org-badge {{ getOrgType($organization) }} mt-1">
                                    {{ $organization->category->name }}
                                </span>
                                @endif
                            </div>
                            
                            <!-- Country Flag Placeholder -->
                            @if($organization->country)
                            <div class="flex-shrink-0 ml-2">
                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                    {{ $organization->country->code ?? substr($organization->country->name, 0, 2) }}
                                </span>
                            </div>
                            @endif
                        </div>
                        
                        @if($organization->city || $organization->country)
                        <p class="text-xs text-gray-500 mt-1">
                            {{ collect([$organization->city?->name, $organization->country?->name])->filter()->join(', ') }}
                        </p>
                        @endif
                        
                        @if($organization->description)
                        <p class="text-xs text-gray-600 mt-2 line-clamp-2">
                            {{ Str::limit($organization->description, 80) }}
                        </p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($organizations->hasPages())
        <div class="p-3 border-t border-gray-200 bg-gray-50">
            <div class="flex justify-center">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-2">
                    <div class="flex items-center justify-center gap-4">
                        <!-- Previous Button -->
                        @if($organizations->onFirstPage())
                            <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-gray-400 bg-gray-100 rounded cursor-not-allowed">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                                {{ __('common.prev') }}
                            </span>
                        @else
                            <a href="{{ $organizations->previousPageUrl() }}" class="inline-flex items-center px-3 py-1 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 hover:border-green-500 hover:text-green-600 transition-all duration-200">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                                {{ __('common.prev') }}
                            </a>
                        @endif
                        
                        <!-- Page Info -->
                        <span class="text-xs text-gray-600">
                            {{ $organizations->firstItem() }}-{{ $organizations->lastItem() }} {{ __('common.of') }} {{ $organizations->total() }}
                        </span>
                        
                        <!-- Next Button -->
                        @if($organizations->hasMorePages())
                            <a href="{{ $organizations->nextPageUrl() }}" class="inline-flex items-center px-3 py-1 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 hover:border-green-500 hover:text-green-600 transition-all duration-200">
                                {{ __('common.next') }}
                                <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        @else
                            <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-gray-400 bg-gray-100 rounded cursor-not-allowed">
                                {{ __('common.next') }}
                                <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Empty State -->
        <div id="emptyState" class="hidden p-8 text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ __('common.no_organizations_found') }}</h3>
            <p class="text-gray-600 text-sm mb-4">{{ __('common.try_adjusting_filters') }}</p>
            <button id="clearFiltersEmpty" onclick="clearAllFilters()" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 transition-colors">
                {{ __('common.clear_filters') }}
            </button>
        </div>
    </div>
    
    <!-- Map Section -->
    <div class="map-section">
        <div id="map"></div>
    </div>
</div>

    <!-- Organization Detail Modal -->
    <div id="organizationModal" class="modal">
        <div class="modal-content">
            <!-- Modal content will be loaded here -->
        </div>
    </div>
</div>
@push('scripts')
<script>
// Organization data from server
const organizations = @json($organizationsData);

// Translation strings for JavaScript
const translations = {
    website: '{{ __('common.website') }}',
    email: '{{ __('common.email') }}',
    call: '{{ __('common.call') }}',
    about: '{{ __('common.about') }}',
    organization_details: '{{ __('common.organization_details') }}',
    contact_information: '{{ __('common.contact_information') }}',
    country: '{{ __('common.country') }}',
    city: '{{ __('common.city') }}',
    established: '{{ __('common.established') }}',
    members: '{{ __('common.members') }}',
    phone: '{{ __('common.phone') }}',
    address: '{{ __('common.address') }}',
    verified: '{{ __('common.verified') }}'
};

let map;
let markers = [];
let infoWindow;

// Initialize the map
function initMap() {
    // Custom map style (light theme)
    const mapStyle = [
        {
            "featureType": "all",
            "elementType": "geometry.fill",
            "stylers": [{"weight": "2.00"}]
        },
        {
            "featureType": "all",
            "elementType": "geometry.stroke", 
            "stylers": [{"color": "#9c9c9c"}]
        },
        {
            "featureType": "landscape",
            "elementType": "geometry.fill",
            "stylers": [{"color": "#ffffff"}]
        },
        {
            "featureType": "poi",
            "elementType": "all",
            "stylers": [{"visibility": "off"}]
        },
        {
            "featureType": "road",
            "elementType": "geometry.fill",
            "stylers": [{"color": "#eeeeee"}]
        },
        {
            "featureType": "road",
            "elementType": "labels.text.fill",
            "stylers": [{"color": "#7b7b7b"}]
        },
        {
            "featureType": "water",
            "elementType": "geometry.fill",
            "stylers": [{"color": "#c8d7d4"}]
        }
    ];
    
    map = new google.maps.Map(document.getElementById("map"), {
        zoom: 4,
        center: { lat: 0, lng: 20 }, // Center on Africa
        styles: mapStyle,
        mapTypeControl: false,
        streetViewControl: false,
        fullscreenControl: true,
        zoomControl: true,
        gestureHandling: 'cooperative'
    });
    
    infoWindow = new google.maps.InfoWindow();
    
    // Initialize markers
    createMarkers();
}

// Create custom markers
function createMarkers() {
    markers = [];
    
    organizations.forEach((org, index) => {
        if (!org.latitude || !org.longitude) return;
        
        const markerIcon = getMarkerIcon(org.type);
        
        const marker = new google.maps.Marker({
            position: { lat: org.latitude, lng: org.longitude },
            map: map,
            title: org.name,
            icon: markerIcon,
            animation: null,
            orgData: org
        });
        
        // Marker click event
        marker.addListener('click', () => {
            selectOrganization(org.id);
            showOrganizationModal(org);
        });
        
        // Marker hover effect
        marker.addListener('mouseover', () => {
            marker.setAnimation(google.maps.Animation.BOUNCE);
            setTimeout(() => marker.setAnimation(null), 750);
        });
        
        markers.push(marker);
    });
    
    // Fit map to show all markers initially
    if (markers.length > 0) {
        const bounds = new google.maps.LatLngBounds();
        markers.forEach(marker => {
            bounds.extend(marker.getPosition());
        });
        map.fitBounds(bounds);
    }
}

// Get marker icon based on organization type
function getMarkerIcon(type) {
    const colors = {
        headquarters: '#F59E0B',
        regional: '#2563EB', 
        subagency: '#16A34A',
        partner: '#7C3AED'
    };
    
    const color = colors[type] || colors.partner;
    
    return {
        path: google.maps.SymbolPath.CIRCLE,
        fillColor: color,
        fillOpacity: 1,
        strokeColor: '#ffffff',
        strokeWeight: 2,
        scale: 8
    };
}

// Note: Filtering is now handled server-side with pagination
// Both map and list show the same organizations from current page

// Map markers are synchronized with the current page results
// This ensures consistency between map and list views

// Results list is now handled server-side with Blade templating
// Pagination and filtering managed by Laravel controller

// Results count is now displayed from server-side pagination data

// Select organization
function selectOrganization(orgId) {
    // Update list selection
    const allCards = document.querySelectorAll('.organization-card');
    allCards.forEach(card => card.classList.remove('selected'));
    
    const selectedCard = document.querySelector(`[data-org-id="${orgId}"]`);
    if (selectedCard) {
        selectedCard.classList.add('selected');
        selectedCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    
    // Highlight marker
    const marker = markers.find(m => m.orgData.id === orgId);
    if (marker) {
        map.panTo(marker.getPosition());
        map.setZoom(Math.max(map.getZoom(), 12));
        
        // Animate marker
        marker.setAnimation(google.maps.Animation.BOUNCE);
        setTimeout(() => marker.setAnimation(null), 1500);
    }
}

// Show organization modal
function showOrganizationModal(org) {
    const modal = document.getElementById('organizationModal');
    const content = modal.querySelector('.modal-content');
    
    content.innerHTML = `
        <div class="p-6">
            <!-- Header -->
            <div class="flex items-start justify-between mb-6">
                <div class="flex items-start space-x-4">
                    <div class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center">
                        ${org.logo_url ? 
                            `<img src="${org.logo_url}" alt="${org.name}" class="w-12 h-12 object-contain">` :
                            `<span class="text-green-700 font-bold text-lg">${org.name.substring(0, 2).toUpperCase()}</span>`
                        }
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">${org.name}</h2>
                        ${org.category ? `<span class="org-badge ${org.type} mt-1">${org.category}</span>` : ''}
                        ${org.is_verified ? '<span class="ml-2 text-green-600 text-sm">✓ Verified</span>' : ''}
                    </div>
                </div>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <!-- Quick Actions -->
            <div class="flex flex-wrap gap-4 mb-6">
                ${org.website ? `
                    <a href="${org.website}" target="_blank" class="flex items-center justify-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        ${translations.website}
                    </a>
                ` : ''}
                ${org.email ? `
                    <a href="mailto:${org.email}" class="flex items-center justify-center px-4 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        ${translations.email}
                    </a>
                ` : ''}
                ${org.phone ? `
                    <a href="tel:${org.phone}" class="flex items-center justify-center px-4 py-2 bg-yellow-50 text-yellow-700 rounded-lg hover:bg-yellow-100 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        ${translations.call}
                    </a>
                ` : ''}
            </div>
            
            <!-- Description -->
            ${org.description ? `
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">${translations.about}</h3>
                    <p class="text-gray-600 leading-relaxed">${org.description}</p>
                </div>
            ` : ''}
            
            <!-- Details -->
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">${translations.organization_details}</h3>
                    <div class="space-y-3 text-sm">
                        ${org.country ? `
                            <div class="flex justify-between">
                                <span class="text-gray-600">${translations.country}:</span>
                                <span class="font-medium">${org.country}</span>
                            </div>
                        ` : ''}
                        ${org.city ? `
                            <div class="flex justify-between">
                                <span class="text-gray-600">${translations.city}:</span>
                                <span class="font-medium">${org.city}</span>
                            </div>
                        ` : ''}
                        ${org.established_year ? `
                            <div class="flex justify-between">
                                <span class="text-gray-600">${translations.established}:</span>
                                <span class="font-medium">${org.established_year}</span>
                            </div>
                        ` : ''}
                        ${org.members_count && org.members_count > 0 ? `
                            <div class="flex justify-between">
                                <span class="text-gray-600">${translations.members}:</span>
                                <span class="font-medium">${org.members_count.toLocaleString()}</span>
                            </div>
                        ` : ''}
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">${translations.contact_information}</h3>
                    <div class="space-y-3 text-sm">
                        ${org.email ? `
                            <div>
                                <span class="text-gray-600 block">${translations.email}:</span>
                                <a href="mailto:${org.email}" class="text-green-600 hover:text-green-700 break-words">${org.email}</a>
                            </div>
                        ` : ''}
                        ${org.phone ? `
                            <div>
                                <span class="text-gray-600 block">${translations.phone}:</span>
                                <a href="tel:${org.phone}" class="text-green-600 hover:text-green-700">${org.phone}</a>
                            </div>
                        ` : ''}
                        ${org.address ? `
                            <div>
                                <span class="text-gray-600 block">${translations.address}:</span>
                                <span class="text-gray-900">${org.address}</span>
                            </div>
                        ` : ''}
                    </div>
                </div>
            </div>
        </div>
    `;
    
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

// Close modal
function closeModal() {
    document.getElementById('organizationModal').classList.remove('active');
    document.body.style.overflow = '';
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Filter chips are now handled by href links, no JavaScript needed
    
    // Country filter is handled by onchange attribute
    
    // Search form submission with debouncing
    const searchForm = document.querySelector('.search-container');
    const searchInput = searchForm ? searchForm.querySelector('input[name="search"]') : null;
    let searchTimeout;
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchForm.submit();
            }, 500);
        });
    }
    
    // Organization cards
    document.querySelectorAll('.organization-card').forEach(card => {
        card.addEventListener('click', function() {
            const orgId = parseInt(this.dataset.orgId);
            const org = organizations.find(o => o.id === orgId);
            if (org) {
                selectOrganization(orgId);
                showOrganizationModal(org);
            }
        });
        
        // Hover effect for map interaction
        card.addEventListener('mouseenter', function() {
            const orgId = parseInt(this.dataset.orgId);
            const marker = markers.find(m => m.orgData.id === orgId);
            if (marker && marker.getVisible() && map && map.getBounds() && map.getBounds().contains(marker.getPosition())) {
                marker.setAnimation(google.maps.Animation.BOUNCE);
                setTimeout(() => marker.setAnimation(null), 500);
            }
        });
    });
    
    // Clear filters buttons (use onclick handlers defined in HTML instead)
    
    // Panel toggle for mobile
    document.getElementById('togglePanel').addEventListener('click', function() {
        const panel = document.getElementById('resultsPanel');
        panel.classList.toggle('collapsed');
        
        const icon = this.querySelector('svg path');
        if (panel.classList.contains('collapsed')) {
            icon.setAttribute('d', 'M9 5l7 7-7 7');
        } else {
            icon.setAttribute('d', 'M15 19l-7-7 7-7');
        }
    });
    
    // Modal backdrop click to close
    document.getElementById('organizationModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
    
    // Keyboard accessibility
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });
});

// This function is now defined above in the pagination section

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

// Clear all filters
function clearAllFilters() {
    const url = new URL(window.location);
    url.searchParams.delete('search');
    url.searchParams.delete('category_id');
    url.searchParams.delete('country_id');
    url.searchParams.delete('page');
    window.location.href = url.toString();
}

// Make initMap available globally for the callback
window.initMap = initMap;
</script>

<!-- Load Google Maps API with standard loading -->
<script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCccNCi23cNNMm4xUrzqiURQgpmzrL7-i0&callback=initMap&loading=async">
</script>
@endpush
@php
// Helper function for organization type classification
function getOrgType($organization) {
    $name = strtolower($organization->name);
    if (strpos($name, 'headquarters') !== false) return 'headquarters';
    if (strpos($name, 'regional') !== false) return 'regional';  
    if (strpos($name, 'agency') !== false) return 'subagency';
    return 'partner';
}
@endphp

@endsection