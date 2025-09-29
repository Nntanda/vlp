@extends('layouts.app')

@section('title', $opportunity->title . ' - AU-VLP Opportunities')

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
    
    .content-body h1, .content-body h2, .content-body h3, .content-body h4, .content-body h5, .content-body h6 {
        margin-top: 2rem;
        margin-bottom: 1rem;
        font-weight: 700;
        color: #1f2937;
    }
    
    .content-body h2 { font-size: 1.875rem; }
    .content-body h3 { font-size: 1.5rem; }
    .content-body h4 { font-size: 1.25rem; }
    
    .content-body p {
        margin-bottom: 1.5rem;
        color: #374151;
    }
    
    .content-body ul, .content-body ol {
        margin-bottom: 1.5rem;
        padding-left: 1.5rem;
    }
    
    .content-body li {
        margin-bottom: 0.5rem;
        color: #374151;
    }
    
    .share-button {
        transition: all 0.3s ease;
    }
    
    .share-button:hover {
        transform: translateY(-2px);
    }
    
    .related-opportunity-card {
        transition: all 0.3s ease;
    }
    
    .related-opportunity-card:hover {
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
    
    .urgent-pulse {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
    
    .deadline-countdown {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        border: 1px solid #fca5a5;
    }
    
    .deadline-countdown.urgent {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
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
                <a href="{{ route('opportunities.public') }}" class="text-gray-500 hover:text-green-600 transition-colors">Opportunities</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-gray-900 font-medium">{{ Str::limit($opportunity->title, 50) }}</span>
            </nav>
        </div>
    </section>

    <!-- Opportunity Header -->
    <article class="bg-white">
        <header class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="animate-fade-in-up">
                <!-- Opportunity Meta -->
                <div class="flex flex-wrap items-center gap-4 mb-6 text-sm">
                    <!-- Type Badge -->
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
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                        {{ ucfirst($opportunity->type) }}
                    </span>

                    @if($opportunity->organization)
                    <div class="flex items-center text-gray-600">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>{{ $opportunity->organization->name }}</span>
                    </div>
                    @endif

                    @if($opportunity->location)
                    <div class="flex items-center text-gray-600">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        </svg>
                        <span>{{ $opportunity->location }}</span>
                    </div>
                    @endif

                    @if($opportunity->remote_allowed)
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-teal-100 text-teal-800">
                        Remote Allowed
                    </span>
                    @endif

                    @if($opportunity->category)
                    <div class="flex items-center">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                            {{ $opportunity->category->name }}
                        </span>
                    </div>
                    @endif

                    @if($opportunity->views_count)
                    <div class="flex items-center text-gray-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <span>{{ number_format($opportunity->views_count) }} views</span>
                    </div>
                    @endif
                </div>

                <!-- Opportunity Title -->
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight mb-6 capitalize">
                    {{ $opportunity->title }}
                </h1>

                <!-- Deadline Alert -->
                @php
                    $daysLeft = round($opportunity->getDaysUntilDeadline());
                @endphp
                @if($daysLeft >= 0)
                <div class="deadline-countdown {{ $daysLeft <= 7 ? 'urgent urgent-pulse' : '' }} rounded-2xl p-6 mb-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold {{ $daysLeft <= 7 ? 'text-white' : 'text-red-800' }} mb-2">
                                @if($daysLeft <= 7)
                                    Application Deadline Approaching!
                                @else
                                    Application Deadline
                                @endif
                            </h3>
                            <p class="{{ $daysLeft <= 7 ? 'text-white' : 'text-red-700' }}">
                                <span class="font-semibold">{{ $opportunity->application_deadline->format('F d, Y') }}</span>
                                ({{ $daysLeft }} {{ Str::plural('day', $daysLeft) }} remaining)
                            </p>
                        </div>
                        @if($opportunity->isAcceptingApplications())
                        <div>
                            <a href="{{ route('opportunities.apply', $opportunity->slug) }}" 
                               class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors shadow-lg">
                                Apply Now
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </header>

        <!-- Opportunity Content -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-4 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-3">
                    <!-- Description -->
                    <section class="mb-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">About This Opportunity</h2>
                        <div class="content-body prose prose-lg max-w-none">
                            {!! nl2br(e($opportunity->description)) !!}
                        </div>
                    </section>

                    <!-- Requirements -->
                    @if($opportunity->requirements)
                    <section class="mb-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Requirements</h2>
                        <div class="content-body prose prose-lg max-w-none">
                            {!! nl2br(e($opportunity->requirements)) !!}
                        </div>
                    </section>
                    @endif

                    <!-- Responsibilities -->
                    @if($opportunity->responsibilities)
                    <section class="mb-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Key Responsibilities</h2>
                        <div class="content-body prose prose-lg max-w-none">
                            {!! nl2br(e($opportunity->responsibilities)) !!}
                        </div>
                    </section>
                    @endif

                    <!-- Benefits -->
                    @if($opportunity->benefits)
                    <section class="mb-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">What We Offer</h2>
                        <div class="content-body prose prose-lg max-w-none">
                            {!! nl2br(e($opportunity->benefits)) !!}
                        </div>
                    </section>
                    @endif

                    <!-- Skills Required -->
                    @if($opportunity->skills_required)
                    <section class="mb-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Skills Required</h2>
                        <div class="content-body prose prose-lg max-w-none">
                            {!! nl2br(e($opportunity->skills_required)) !!}
                        </div>
                    </section>
                    @endif

                    <!-- Languages -->
                    @if($opportunity->language_requirements)
                    <section class="mb-12">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Language Requirements</h2>
                        <div class="content-body prose prose-lg max-w-none">
                            {!! nl2br(e($opportunity->language_requirements)) !!}
                        </div>
                    </section>
                    @endif

                    <!-- Footer -->
                    <footer class="mt-12 pt-8 border-t border-gray-200">
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                            <!-- Share Buttons -->
                            <div class="flex items-center space-x-3">
                                <span class="text-gray-700 font-medium">Share this opportunity:</span>
                                
                                <!-- Twitter -->
                                <button onclick="shareToSocial('twitter', '{{ request()->fullUrl() }}', '{{ $opportunity->title }}')" 
                                        class="share-button inline-flex items-center justify-center w-10 h-10 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                    </svg>
                                </button>
                                
                                <!-- Facebook -->
                                <button onclick="shareToSocial('facebook', '{{ request()->fullUrl() }}')" 
                                        class="share-button inline-flex items-center justify-center w-10 h-10 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </button>
                                
                                <!-- LinkedIn -->
                                <button onclick="shareToSocial('linkedin', '{{ request()->fullUrl() }}')" 
                                        class="share-button inline-flex items-center justify-center w-10 h-10 bg-blue-700 text-white rounded-full hover:bg-blue-800 transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                    </svg>
                                </button>
                                
                                <!-- Copy Link -->
                                <button onclick="copyToClipboard('{{ request()->fullUrl() }}')" 
                                        class="share-button inline-flex items-center justify-center w-10 h-10 bg-gray-600 text-white rounded-full hover:bg-gray-700 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>

                                <!-- WhatsApp -->
                                <button onclick="shareToSocial('whatsapp', '{{ request()->fullUrl() }}', '{{ $opportunity->title }}')" 
                                        class="share-button inline-flex items-center justify-center w-10 h-10 bg-green-500 text-white rounded-full hover:bg-green-600 transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.087"/>
                                    </svg>
                                </button>
                            </div>
                            
                            <!-- Updated Info -->
                            <div class="text-sm text-gray-500">
                                <span>Updated {{ $opportunity->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </footer>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="sticky top-8 space-y-8">
                        <!-- Application Section -->
                        <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-2xl p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Ready to Apply?</h3>
                            
                            @if($opportunity->isAcceptingApplications())
                                <div class="space-y-3 mb-4">
                                    <a href="{{ route('opportunities.apply', $opportunity->slug) }}" 
                                       class="block w-full bg-green-600 text-white text-center px-4 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors">
                                        Apply Now
                                    </a>
                                    
                                    @if($opportunity->external_url)
                                    <a href="{{ $opportunity->external_url }}" target="_blank" rel="noopener noreferrer"
                                       class="block w-full border-2 border-green-600 text-green-600 text-center px-4 py-3 rounded-xl font-semibold hover:bg-green-600 hover:text-white transition-colors">
                                        External Application
                                        <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                    @endif
                                </div>
                            @else
                                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                                    <p class="text-red-800 font-semibold">
                                        @if($opportunity->isExpired())
                                            Application Deadline Passed
                                        @elseif($opportunity->isFull())
                                            Application Slots Full
                                        @else
                                            Applications Closed
                                        @endif
                                    </p>
                                </div>
                            @endif
                            
                            <div class="space-y-2 text-sm text-gray-600">
                                @if($opportunity->max_applicants)
                                <div class="flex justify-between">
                                    <span>Applications:</span>
                                    <span class="font-semibold">{{ $opportunity->current_applicants }}/{{ $opportunity->max_applicants }}</span>
                                </div>
                                @endif
                                
                                <div class="flex justify-between">
                                    <span>Deadline:</span>
                                    <span class="font-semibold">{{ $opportunity->application_deadline->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Opportunity Details -->
                        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Opportunity Details</h3>
                            <div class="space-y-3 text-sm">
                                @if($opportunity->duration)
                                <div class="flex flex-col space-y-1">
                                    <span class="text-gray-600">Duration</span>
                                    <span class="font-semibold text-gray-900">{{ $opportunity->duration }}</span>
                                </div>
                                @endif
                                
                                @if($opportunity->time_commitment)
                                <div class="flex flex-col space-y-1">
                                    <span class="text-gray-600">Time Commitment</span>
                                    <span class="font-semibold text-gray-900">{{ $opportunity->time_commitment }}</span>
                                </div>
                                @endif
                                
                                @if($opportunity->experience_level)
                                <div class="flex flex-col space-y-1">
                                    <span class="text-gray-600">Experience Level</span>
                                    <span class="font-semibold text-gray-900">{{ ucfirst($opportunity->experience_level) }}</span>
                                </div>
                                @endif

                                @if($opportunity->start_date)
                                <div class="flex flex-col space-y-1">
                                    <span class="text-gray-600">Start Date</span>
                                    <span class="font-semibold text-gray-900">{{ $opportunity->start_date->format('M d, Y') }}</span>
                                </div>
                                @endif

                                @if($opportunity->age_requirements)
                                <div class="flex flex-col space-y-1">
                                    <span class="text-gray-600">Age</span>
                                    <span class="font-semibold text-gray-900">{{ $opportunity->age_requirements }}</span>
                                </div>
                                @endif

                                @if($opportunity->education_requirements)
                                <div class="flex flex-col space-y-1">
                                    <span class="text-gray-600">Education</span>
                                    <span class="font-semibold text-gray-900 break-words">{{ $opportunity->education_requirements }}</span>
                                </div>
                                @endif

                                @if($opportunity->views_count)
                                <div class="flex flex-col space-y-1">
                                    <span class="text-gray-600">Views</span>
                                    <span class="font-semibold text-gray-900">{{ number_format($opportunity->views_count) }}</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Contact Information -->
                        @if($opportunity->contact_email || $opportunity->contact_phone)
                        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Contact Information</h3>
                            <div class="space-y-4 text-sm">
                                @if($opportunity->contact_email)
                                <div class="flex flex-col space-y-2">
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        <span>Email</span>
                                    </div>
                                    <a href="mailto:{{ $opportunity->contact_email }}" class="text-green-600 hover:text-green-700 font-medium break-all">
                                        {{ $opportunity->contact_email }}
                                    </a>
                                </div>
                                @endif
                                
                                @if($opportunity->contact_phone)
                                <div class="flex flex-col space-y-2">
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        <span>Phone</span>
                                    </div>
                                    <a href="tel:{{ $opportunity->contact_phone }}" class="text-green-600 hover:text-green-700 font-medium">
                                        {{ $opportunity->contact_phone }}
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </article>

    <!-- Related Opportunities Section -->
    @if(isset($relatedOpportunities) && $relatedOpportunities->count() > 0)
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Similar Opportunities</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-green-500 to-green-600 mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($relatedOpportunities as $relatedOpp)
                <article class="related-opportunity-card bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                    <!-- Header -->
                    <div class="p-6">
                        <!-- Type Badge -->
                        @php
                            $relatedTypeBadges = [
                                'volunteer' => 'bg-blue-100 text-blue-800',
                                'internship' => 'bg-purple-100 text-purple-800',
                                'fellowship' => 'bg-yellow-100 text-yellow-800',
                                'scholarship' => 'bg-indigo-100 text-indigo-800',
                                'job' => 'bg-green-100 text-green-800',
                                'grant' => 'bg-pink-100 text-pink-800'
                            ];
                            $relatedBadgeClass = $relatedTypeBadges[$relatedOpp->type] ?? 'bg-gray-100 text-gray-800';
                        @endphp
                        <div class="mb-3">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $relatedBadgeClass }}">
                                {{ ucfirst($relatedOpp->type) }}
                            </span>
                            
                            @php $relatedDaysLeft = round($relatedOpp->getDaysUntilDeadline()); @endphp
                            @if($relatedDaysLeft <= 7 && $relatedDaysLeft >= 0)
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 ml-2">
                                Urgent
                            </span>
                            @endif
                        </div>
                        
                        <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 hover:text-green-600 transition-colors">
                            <a href="{{ route('opportunities.show', $relatedOpp->slug) }}">
                                {{ $relatedOpp->title }}
                            </a>
                        </h3>
                        
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            {{ Str::limit($relatedOpp->description, 120) }}
                        </p>
                        
                        <!-- Meta Info -->
                        <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                            @if($relatedOpp->location)
                            <div class="flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                {{ Str::limit($relatedOpp->location, 20) }}
                            </div>
                            @endif
                            
                            <div>
                                {{ $relatedDaysLeft >= 0 ? $relatedDaysLeft . ' days left' : 'Expired' }}
                            </div>
                        </div>
                        
                        <!-- Action -->
                        <div class="flex items-center justify-between">
                            <a href="{{ route('opportunities.show', $relatedOpp->slug) }}" 
                               class="text-green-600 font-semibold hover:text-green-700 transition-colors text-sm group">
                                View Details
                                <svg class="w-3 h-3 ml-1 transform group-hover:translate-x-1 transition-transform inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                            
                            @if($relatedOpp->isAcceptingApplications())
                            <a href="{{ route('opportunities.apply', $relatedOpp->slug) }}" 
                               class="bg-green-600 text-white px-3 py-1 rounded-lg font-semibold hover:bg-green-700 transition-colors text-xs">
                                Apply
                            </a>
                            @endif
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('opportunities.public') }}" 
                   class="inline-flex items-center bg-green-600 text-white px-8 py-4 rounded-2xl font-semibold text-lg hover:bg-green-700 transition-colors shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    View All Opportunities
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

    // Deadline countdown animation
    const urgentElements = document.querySelectorAll('.urgent-pulse');
    urgentElements.forEach(element => {
        // Add extra visual emphasis for urgent deadlines
        element.style.animationDuration = '1.5s';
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
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        try {
            document.execCommand('copy');
            alert('Link copied to clipboard!');
        } catch (err) {
            alert('Failed to copy link');
        }
        document.body.removeChild(textArea);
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
        case 'whatsapp':
            shareUrl = `https://wa.me/?text=${encodedTitle} ${encodedUrl}`;
            break;
    }
    
    if (shareUrl) {
        window.open(shareUrl, '_blank', 'width=600,height=400,scrollbars=yes,resizable=yes');
    }
}
</script>
@endpush
@endsection