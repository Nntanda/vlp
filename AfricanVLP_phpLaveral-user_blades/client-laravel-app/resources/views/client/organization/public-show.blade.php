@extends('layouts.app')

@section('title', $organization->name . ' - AU-VLP Organizations')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .font-inter { font-family: 'Inter', sans-serif; }
    .gradient-bg { background: linear-gradient(135deg, #0F5132 0%, #16a34a 100%); }
    
    .content-body {
        line-height: 1.8;
    }
    
    .content-body p {
        margin-bottom: 1.5rem;
        color: #374151;
    }
    
    .share-button {
        transition: all 0.3s ease;
    }
    
    .share-button:hover {
        transform: translateY(-2px);
    }
    
    .related-organization-card {
        transition: all 0.3s ease;
    }
    
    .related-organization-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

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
        animation: fadeInUp 0.8s ease-out forwards;
    }
    
    .engagement-badge {
        background: linear-gradient(135deg, #16a34a, #15803d);
        color: white;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        display: inline-block;
    }
    
    .stat-card {
        background: linear-gradient(135deg, #f0fdf4, #dcfce7);
        border: 1px solid #bbf7d0;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
</style>
@endpush

@section('content')
@php
    $currentLocale = session('locale', config('app.locale'));
    app()->setLocale($currentLocale);
@endphp
<div class="font-inter">
    <!-- Reading Progress Bar -->
    <div id="reading-progress" class="fixed top-0 left-0 w-0 h-1 bg-green-600 z-50 transition-all duration-300"></div>

    <!-- Breadcrumb -->
    <section class="bg-gray-50 py-6 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-green-600 transition-colors">{{ __('common.home') }}</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <a href="{{ route('organizations.public') }}" class="text-gray-500 hover:text-green-600 transition-colors">{{ __('common.organizations') }}</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-gray-900 font-medium">{{ Str::limit($organization->name, 50) }}</span>
            </nav>
        </div>
    </section>

    <!-- Organization Header -->
    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="animate-fade-in-up">
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Logo and Basic Info -->
                    <div class="flex-shrink-0">
                        <div class="w-32 h-32 bg-white rounded-2xl shadow-lg border border-gray-200 flex items-center justify-center">
                            @if($organization->logo)
                                <img src="{{ $organization->getLogoUrl() }}" alt="{{ $organization->name }}" class="w-24 h-24 object-contain">
                            @else
                                <span class="text-green-700 font-bold text-3xl">
                                    {{ strtoupper(substr($organization->name, 0, 2)) }}
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Organization Info -->
                    <div class="flex-1">
                        <!-- Organization Meta -->
                        <div class="flex flex-wrap items-center gap-4 mb-4 text-sm">
                            @if($organization->category)
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold">
                                {{ $organization->category->name }}
                            </span>
                            @endif

                            @if($organization->is_verified)
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2L13.09 8.26L22 9L17 14L18.18 23L12 19.77L5.82 23L7 14L2 9L10.91 8.26L12 2Z"/>
                                </svg>
                                {{ __('common.verified') }}
                            </span>
                            @endif

                            @if($organization->is_featured)
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">
                                {{ __('common.featured') }}
                            </span>
                            @endif
                        </div>

                        <!-- Organization Name -->
                        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight mb-4">
                            {{ $organization->name }}
                        </h1>

                        <!-- Location and Established -->
                        <div class="flex flex-wrap items-center gap-6 mb-6 text-gray-600">
                            @if($organization->country || $organization->city)
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                <span class="font-medium">{{ $organization->getFullAddress() }}</span>
                            </div>
                            @endif

                            @if($organization->established_year)
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>{{ __('common.established') }} {{ $organization->established_year }} • {{ $organization->getAgeText() }}</span>
                            </div>
                            @endif
                        </div>

                        <!-- Social Media Links -->
                        @if($organization->hasSocialMedia())
                        <div class="flex items-center space-x-4 mb-6">
                            <span class="text-gray-700 font-medium">{{ __('common.connect') }}</span>
                            @if($organization->website)
                            <a href="{{ $organization->website }}" target="_blank" rel="noopener noreferrer"
                               class="text-gray-600 hover:text-green-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                            @endif
                            @foreach($organization->getSocialMediaLinks() as $platform => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                               class="text-gray-600 hover:text-green-600 transition-colors">
                                @if($platform === 'facebook')
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                @elseif($platform === 'twitter')
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                    </svg>
                                @elseif($platform === 'linkedin')
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                    </svg>
                                @elseif($platform === 'instagram')
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12.017 0C8.396 0 7.989.016 6.756.072 5.526.129 4.718.284 4.02.536c-.708.253-1.308.592-1.907 1.19-.599.6-.937 1.2-1.19 1.91-.252.697-.407 1.505-.464 2.734C.016 7.639 0 8.046 0 11.667c0 3.62.016 4.027.072 5.26.057 1.23.212 2.037.464 2.735.253.708.591 1.308 1.19 1.906.6.599 1.2.937 1.91 1.19.697.252 1.505.407 2.734.464 1.233.056 1.64.072 5.26.072 3.62 0 4.027-.016 5.26-.072 1.23-.057 2.037-.212 2.735-.464.708-.253 1.308-.591 1.906-1.19.599-.6.937-1.2 1.19-1.91.252-.698.407-1.505.464-2.734.056-1.233.072-1.64.072-5.26 0-3.62-.016-4.027-.072-5.26-.057-1.23-.212-2.037-.464-2.735-.253-.708-.591-1.308-1.19-1.906-.6-.599-1.2-.937-1.91-1.19-.698-.252-1.505-.407-2.734-.464C16.044.016 15.637 0 12.017 0zM12.017 2.183c3.554 0 3.97.016 5.37.072 1.295.059 1.998.274 2.468.456.621.242 1.064.532 1.529.997.465.464.755.907.997 1.528.182.47.397 1.173.456 2.469.056 1.399.072 1.815.072 5.369 0 3.555-.016 3.97-.072 5.37-.059 1.295-.274 1.998-.456 2.468-.242.621-.532 1.064-.997 1.529-.464.465-.907.755-1.528.997-.47.182-1.173.397-2.469.456-1.399.056-1.815.072-5.369.072-3.555 0-3.97-.016-5.37-.072-1.295-.059-1.998-.274-2.468-.456-.621-.242-1.064-.532-1.529-.997-.465-.464-.755-.907-.997-1.528-.182-.47-.397-1.173-.456-2.469-.056-1.399-.072-1.815-.072-5.369 0-3.555.016-3.97.072-5.37.059-1.295.274-1.998.456-2.468.242-.621.532-1.064.997-1.529.464-.465.907-.755 1.528-.997.47-.182 1.173-.397 2.469-.456 1.399-.056 1.815-.072 5.369-.072z"/>
                                        <path d="M12.017 5.838a5.996 5.996 0 1 0 0 11.992 5.996 5.996 0 0 0 0-11.992zm0 9.892a3.896 3.896 0 1 1 0-7.792 3.896 3.896 0 0 1 0 7.792z"/>
                                        <circle cx="18.406" cy="5.594" r="1.44"/>
                                    </svg>
                                @endif
                            </a>
                            @endforeach
                        </div>
                        @endif

                        <!-- Quick Stats -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @if($organization->getActiveMembersCount() > 0)
                            <div class="stat-card rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-green-700">{{ number_format($organization->getActiveMembersCount()) }}</div>
                                <div class="text-sm text-gray-600">{{ __('common.members') }}</div>
                            </div>
                            @endif

                            @if($organization->getTotalVolunteersCount() > 0)
                            <div class="stat-card rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-green-700">{{ number_format($organization->getTotalVolunteersCount()) }}</div>
                                <div class="text-sm text-gray-600">{{ __('common.volunteers') }}</div>
                            </div>
                            @endif

                            @if($organization->people_served_per_year)
                            <div class="stat-card rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-green-700">{{ number_format($organization->people_served_per_year) }}</div>
                                <div class="text-sm text-gray-600">{{ __('common.served_per_year') }}</div>
                            </div>
                            @endif

                            @if($organization->average_volunteer_hours)
                            <div class="stat-card rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-green-700">{{ number_format($organization->average_volunteer_hours) }}</div>
                                <div class="text-sm text-gray-600">{{ __('common.avg_hours') }}</div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Organization Content -->
    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
            <div class="grid lg:grid-cols-4 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-3">
                    <!-- About Section -->
                    @if($organization->description)
                    <section class="mb-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ str_replace('{name}', $organization->name, __('common.about_organization')) }}</h2>
                        <div class="content-body prose prose-lg max-w-none">
                            {!! nl2br(e($organization->description)) !!}
                        </div>
                    </section>
                    @endif

                    <!-- Engagement Areas -->
                    @if($organization->engagementAreas->count() > 0)
                    <section class="mb-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ __('common.areas_of_engagement') }}</h2>
                        <div class="flex flex-wrap gap-3">
                            @foreach($organization->engagementAreas as $area)
                            <span class="engagement-badge">
                                {{ $area->name }}
                            </span>
                            @endforeach
                        </div>
                    </section>
                    @endif

                    <!-- Contact Information -->
                    @if($organization->email || $organization->phone_number || $organization->address)
                    <section class="mb-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ __('common.contact_information') }}</h2>
                        <div class="bg-gray-50 rounded-2xl p-6">
                            <div class="grid md:grid-cols-2 gap-6">
                                @if($organization->email)
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <div>
                                        <div class="text-sm text-gray-600">{{ __('common.email') }}</div>
                                        <a href="mailto:{{ $organization->email }}" class="text-green-600 hover:text-green-700 font-medium">
                                            {{ $organization->email }}
                                        </a>
                                    </div>
                                </div>
                                @endif

                                @if($organization->phone_number)
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <div>
                                        <div class="text-sm text-gray-600">{{ __('common.phone') }}</div>
                                        <a href="tel:{{ $organization->phone_number }}" class="text-green-600 hover:text-green-700 font-medium">
                                            {{ $organization->phone_number }}
                                        </a>
                                    </div>
                                </div>
                                @endif

                                @if($organization->address)
                                <div class="flex items-start md:col-span-2">
                                    <svg class="w-5 h-5 mr-3 mt-1 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    <div>
                                        <div class="text-sm text-gray-600">{{ __('common.address') }}</div>
                                        <div class="text-gray-900">{{ $organization->getFullAddress() }}</div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </section>
                    @endif

                    <!-- Share Section -->
                    <footer class="pt-8 border-t border-gray-200">
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                            <div class="flex items-center space-x-3">
                                <span class="text-gray-700 font-medium">{{ __('common.share_this_organization') }}</span>
                                
                                <!-- Social Share Buttons -->
                                <button onclick="shareToSocial('twitter', '{{ request()->fullUrl() }}', '{{ $organization->name }}')" 
                                        class="share-button inline-flex items-center justify-center w-10 h-10 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                    </svg>
                                </button>
                                
                                <button onclick="shareToSocial('facebook', '{{ request()->fullUrl() }}')" 
                                        class="share-button inline-flex items-center justify-center w-10 h-10 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </button>
                                
                                <button onclick="shareToSocial('linkedin', '{{ request()->fullUrl() }}')" 
                                        class="share-button inline-flex items-center justify-center w-10 h-10 bg-blue-700 text-white rounded-full hover:bg-blue-800 transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                    </svg>
                                </button>
                                
                                <button onclick="copyToClipboard('{{ request()->fullUrl() }}')" 
                                        class="share-button inline-flex items-center justify-center w-10 h-10 bg-gray-600 text-white rounded-full hover:bg-gray-700 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                            
                            <div class="text-sm text-gray-500">
                                <span>{{ str_replace('{time}', $organization->updated_at->diffForHumans(), __('common.updated_time_ago')) }}</span>
                            </div>
                        </div>
                    </footer>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="sticky top-8 space-y-8">
                        <!-- Quick Actions -->
                        <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-2xl p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('common.get_involved') }}</h3>
                            <div class="space-y-3">
                                @if($organization->website)
                                <a href="{{ $organization->website }}" target="_blank" rel="noopener noreferrer"
                                   class="block w-full bg-green-600 text-white text-center px-4 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors">
                                    {{ __('common.visit_website') }}
                                </a>
                                @endif
                                
                                @if($organization->email)
                                <a href="mailto:{{ $organization->email }}" 
                                   class="block w-full border-2 border-green-600 text-green-600 text-center px-4 py-3 rounded-xl font-semibold hover:bg-green-600 hover:text-white transition-colors">
                                    {{ __('common.contact_organization') }}
                                </a>
                                @endif
                            </div>
                        </div>

                        <!-- Organization Details -->
                        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('common.organization_details') }}</h3>
                            <div class="space-y-4 text-sm">
                                @if($organization->category)
                                <div>
                                    <span class="text-gray-600 block">{{ __('common.category') }}</span>
                                    <span class="font-semibold text-gray-900">{{ $organization->category->name }}</span>
                                </div>
                                @endif
                                
                                @if($organization->institutionType)
                                <div>
                                    <span class="text-gray-600 block">{{ __('common.institution_type') }}</span>
                                    <span class="font-semibold text-gray-900">{{ $organization->institutionType->name }}</span>
                                </div>
                                @endif

                                @if($organization->employee_count)
                                <div>
                                    <span class="text-gray-600 block">{{ __('common.employees') }}</span>
                                    <span class="font-semibold text-gray-900">{{ number_format($organization->employee_count) }}</span>
                                </div>
                                @endif

                                @if($organization->established_year)
                                <div>
                                    <span class="text-gray-600 block">{{ __('common.established') }}</span>
                                    <span class="font-semibold text-gray-900">{{ $organization->established_year }}</span>
                                </div>
                                @endif

                                @if($organization->country)
                                <div>
                                    <span class="text-gray-600 block">{{ __('common.country') }}</span>
                                    <span class="font-semibold text-gray-900">{{ $organization->country->name }}</span>
                                </div>
                                @endif

                                @if($organization->city)
                                <div>
                                    <span class="text-gray-600 block">{{ __('common.city') }}</span>
                                    <span class="font-semibold text-gray-900">{{ $organization->city->name }}</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Impact Statistics -->
                        @if($organization->hasSurveyData() || $organization->hasVolunteerData())
                        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('common.impact_reach') }}</h3>
                            <div class="space-y-4">
                                @if($organization->people_served_per_year)
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600 text-sm">{{ __('common.people_served_per_year') }}</span>
                                    <span class="font-bold text-green-600">{{ number_format($organization->people_served_per_year) }}</span>
                                </div>
                                @endif

                                @if($organization->volunteers_engaged)
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600 text-sm">{{ __('common.volunteers_engaged') }}</span>
                                    <span class="font-bold text-green-600">{{ number_format($organization->volunteers_engaged) }}</span>
                                </div>
                                @endif

                                @if($organization->average_volunteer_hours)
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600 text-sm">{{ __('common.avg_volunteer_hours') }}</span>
                                    <span class="font-bold text-green-600">{{ number_format($organization->average_volunteer_hours, 1) }}</span>
                                </div>
                                @endif

                                @if($organization->volunteers_male && $organization->volunteers_female)
                                <div>
                                    <span class="text-gray-600 text-sm block mb-2">{{ __('common.volunteer_demographics') }}</span>
                                    <div class="space-y-1">
                                        <div class="flex items-center justify-between text-xs">
                                            <span>{{ __('common.male') }}</span>
                                            <span class="font-semibold">{{ number_format($organization->volunteers_male) }} ({{ $organization->getVolunteerGenderDistribution()['male'] }}%)</span>
                                        </div>
                                        <div class="flex items-center justify-between text-xs">
                                            <span>{{ __('common.female') }}</span>
                                            <span class="font-semibold">{{ number_format($organization->volunteers_female) }} ({{ $organization->getVolunteerGenderDistribution()['female'] }}%)</span>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Organizations Section -->
    @if(isset($relatedOrganizations) && $relatedOrganizations->count() > 0)
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ __('common.similar_organizations') }}</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-green-500 to-green-600 mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($relatedOrganizations as $relatedOrg)
                <article class="related-organization-card bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                    <!-- Header -->
                    <div class="relative h-32 bg-gradient-to-br from-green-500 to-green-600">
                        <div class="absolute inset-0 bg-black/10"></div>
                        <div class="absolute bottom-4 left-4 right-4">
                            <div class="flex items-end space-x-3">
                                <div class="w-12 h-12 bg-white rounded-lg shadow-lg flex items-center justify-center flex-shrink-0">
                                    @if($relatedOrg->logo)
                                        <img src="{{ $relatedOrg->getLogoUrl() }}" alt="{{ $relatedOrg->name }}" class="w-8 h-8 object-contain">
                                    @else
                                        <span class="text-green-700 font-bold text-sm">
                                            {{ strtoupper(substr($relatedOrg->name, 0, 2)) }}
                                        </span>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-white font-bold text-base line-clamp-1">
                                        {{ $relatedOrg->name }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6">
                        @if($relatedOrg->category)
                        <div class="mb-3">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-semibold">
                                {{ $relatedOrg->category->name }}
                            </span>
                        </div>
                        @endif
                        
                        @if($relatedOrg->country || $relatedOrg->city)
                        <div class="flex items-center text-gray-600 text-sm mb-3">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            {{ collect([$relatedOrg->city?->name, $relatedOrg->country?->name])->filter()->join(', ') }}
                        </div>
                        @endif
                        
                        @if($relatedOrg->description)
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            {{ Str::limit($relatedOrg->description, 100) }}
                        </p>
                        @endif
                        
                        <!-- Stats -->
                        <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                            @if($relatedOrg->getActiveMembersCount() > 0)
                            <div>{{ number_format($relatedOrg->getActiveMembersCount()) }} {{ __('common.members') }}</div>
                            @endif
                            @if($relatedOrg->established_year)
                            <div>{{ __('common.since') }} {{ $relatedOrg->established_year }}</div>
                            @endif
                        </div>
                        
                        <!-- Action -->
                        <a href="{{ route('organizations.public.show', $relatedOrg) }}" 
                           class="inline-flex items-center text-green-600 font-semibold hover:text-green-700 transition-colors text-sm group">
                            {{ __('common.learn_more') }}
                            <svg class="w-3 h-3 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('organizations.public') }}" 
                   class="inline-flex items-center bg-green-600 text-white px-8 py-4 rounded-2xl font-semibold text-lg hover:bg-green-700 transition-colors shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    {{ __('common.view_all_organizations') }}
                    <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- Newsletter Section -->
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-3xl p-10">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">
                    {{ __('common.connect_with_african_organizations') }}
                </h2>
                <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                    {{ __('common.newsletter_show_desc') }}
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

    // Smooth scrolling for internal links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

// Copy link to clipboard functionality
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        const button = event.target.closest('button');
        const originalContent = button.innerHTML;
        button.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
        button.classList.remove('bg-gray-600');
        button.classList.add('bg-green-600');
        
        setTimeout(() => {
            button.innerHTML = originalContent;
            button.classList.remove('bg-green-600');
            button.classList.add('bg-gray-600');
        }, 2000);
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        alert('Link copied to clipboard!');
    });
}

// Social sharing functionality
function shareToSocial(platform, url, title = '') {
    let shareUrl = '';
    const encodedUrl = encodeURIComponent(url);
    const encodedTitle = encodeURIComponent(title);
    
    switch(platform) {
        case 'twitter':
            shareUrl = `https://twitter.com/intent/tweet?url=${encodedUrl}&text=${encodedTitle}`;
            break;
        case 'facebook':
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}`;
            break;
        case 'linkedin':
            shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${encodedUrl}`;
            break;
    }
    
    if (shareUrl) {
        window.open(shareUrl, '_blank', 'width=600,height=400,scrollbars=yes,resizable=yes');
    }
}
</script>
@endpush
@endsection