@extends('layouts.app')

@php
    $currentLocale = session('locale', config('app.locale'));
    if ($currentLocale !== 'en') {
        app()->setLocale($currentLocale);
    }
@endphp

@section('title', __('common.welcome_title'))

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .font-inter { font-family: 'Inter', sans-serif; }
    .gradient-bg { background: linear-gradient(135deg, #0F5132 0%, #16a34a 100%); }
    .glass-effect {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .slide {
        transition: opacity 0.8s ease-in-out, transform 0.8s ease-in-out;
    }
    .slide.active { opacity: 1; transform: translateX(0); }
    .slide.inactive { opacity: 0; transform: translateX(100px); }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    .animate-float { animation: float 6s ease-in-out infinite; }
    .hover-scale { transition: transform 0.3s ease; }
    .hover-scale:hover { transform: scale(1.05); }
    .tab-btn.active {
        background-color: #16a34a !important;
        color: white !important;
    }
    .tab-indicator {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 3px;
        background: linear-gradient(90deg, #16a34a, #22c55e);
        transition: all 0.3s ease;
        border-radius: 2px;
    }
    .animate-slide-up-container {
    position: relative;
    max-width: 650px;
    margin: 0 0 5% 1%; /* Ensures left and bottom margin */
    animation: slideUp 1s ease-out forwards;
}

.slide {
    transition: opacity 0.8s ease-in-out, transform 0.8s ease-in-out;
    display: flex;
    justify-content: flex-start; /* Align content to the left */
    align-items: flex-end; /* Align content to the bottom */
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .animate-slide-up-container {
        margin: 0 5% 3% 5%; /* Slightly adjusted for mobile */
    }
    
    .animate-slide-up-container .ml-6 {
        margin-left: 1rem;
        padding: 1rem;
    }
    
    h1.text-5xl {
        font-size: 2.25rem; /* Adjusted for better mobile fit */
    }
}
</style>
@endpush

@section('content')
<div class="font-inter">
    <!-- Hero Section with Slider -->
    <section class="relative h-[70vh] min-h-[500px] max-h-[600px] overflow-hidden gradient-bg">
        <!-- Slides Container -->
        <div class="relative h-full">
            @if(isset($sliders) && $sliders->count() > 0)
                @foreach($sliders as $index => $slider)
                <div class="slide {{ $index === 0 ? 'active' : 'inactive' }} absolute inset-0 flex items-end justify-start"
                     @if($slider->image) style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.3)), url('{{ $slider->image_url }}'); background-size: cover; background-position: center;" @endif>
                    <div class="z-10 px-4 sm:px-6 lg:px-8 w-full">
                        <div class="animate-slide-up-container">
                            <div class="ml-6 bg-gradient-to-r bg-black bg-opacity-45 p-6 rounded-lg border-l-4 border-yellow-400 shadow-1xl">
                                <h1 class="text-5xl md:text-4xl font-bold text-white mb-6 leading-tight">
                                    {!! str_replace(['AU-VLP', 'Africa', 'African'], ['<span class="bg-gradient-to-r from-yellow-400 to-yellow-300 bg-clip-text text-transparent">AU-VLP</span>', '<span class="bg-gradient-to-r from-yellow-400 to-yellow-300 bg-clip-text text-transparent">Africa</span>', '<span class="bg-gradient-to-r from-yellow-400 to-yellow-300 bg-clip-text text-transparent">African</span>'], $slider->title) !!}
                                </h1>
                                @if($slider->description)
                                <p class="text-xl md:text-lg text-gray-200 mb-8 max-w-3xl leading-relaxed">
                                    {{ $slider->description }}
                                </p>
                                @endif
                                <div class="flex flex-col sm:flex-row gap-4">
                                    @if($slider->button_text && $slider->button_url)
                                    <a href="{{ $slider->button_url }}" 
                                       class="bg-yellow-400 text-black px-6 py-3 rounded-2xl font-semibold text-lg hover:bg-yellow-300 transition-all hover-scale shadow-lg">
                                        {{ $slider->button_text }}
                                    </a>
                                    @endif
                                    <button class="glass-effect text-white px-6 py-3 rounded-2xl font-semibold text-lg hover:bg-white/20 transition-all">
                                        {{ __('common.learn_more') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Floating Elements -->
                    <div class="absolute top-20 left-10 w-20 h-20 bg-yellow-400/20 rounded-full animate-float"></div>
                    <div class="absolute bottom-32 right-16 w-16 h-16 bg-white/10 rounded-full animate-float" style="animation-delay: 2s;"></div>
                    <div class="absolute top-1/2 right-8 w-12 h-12 bg-green-400/30 rounded-full animate-float" style="animation-delay: 4s;"></div>
                </div>
                @endforeach
            @else
                <!-- Default Hero Content -->
                <div class="slide active absolute inset-0 flex items-end justify-start">
                    <div class="z-10 px-4 sm:px-6 lg:px-8 w-full">
                        <div class="animate-slide-up-container">
                            <!-- Yellow accent bar on the left -->
                            <div class="absolute left-0 top-0 h-full w-2 bg-yellow-400 rounded-l-lg"></div>
                            
                            <!-- Content with background -->
                            <div class="ml-6 bg-gradient-to-r from-green-900/90 to-green-800/70 backdrop-blur-md p-6 rounded-lg border-l-4 border-yellow-400 shadow-2xl">
                                <h1 class="text-5xl md:text-4xl font-bold text-white mb-6 leading-tight">
                                    {{ __('common.empowering_africa') }}
                                    <span class="bg-gradient-to-r from-yellow-400 to-yellow-300 bg-clip-text text-transparent">
                                        {{ __('common.africa') }}
                                    </span>
                                    <br>{{ __('common.through_volunteerism') }}
                                </h1>
                                <p class="text-xl md:text-lg text-gray-200 mb-8 max-w-3xl leading-relaxed">
                                    {{ __('common.au_vlp_description') }}
                                </p>
                                <div class="flex flex-col sm:flex-row gap-4">
                                    @guest
                                        <a href="{{ route('registration.index') }}" 
                                           class="bg-yellow-400 text-black px-6 py-3 rounded-2xl font-semibold text-lg hover:bg-yellow-300 transition-all hover-scale shadow-lg">
                                            {{ __('common.join_au_vlp') }}
                                        </a>
                                        <a href="{{ route('login') }}" 
                                           class="glass-effect text-white px-6 py-3 rounded-2xl font-semibold text-lg hover:bg-white/20 transition-all">
                                            {{ __('common.sign_in') }}
                                        </a>
                                    @else
                                        <a href="{{ route('volunteer.dashboard') }}" 
                                           class="bg-yellow-400 text-black px-6 py-3 rounded-2xl font-semibold text-lg hover:bg-yellow-300 transition-all hover-scale shadow-lg">
                                            {{ __('common.go_to_dashboard') }}
                                        </a>
                                    @endguest
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="absolute top-20 left-10 w-20 h-20 bg-yellow-400/20 rounded-full animate-float"></div>
                    <div class="absolute bottom-32 right-16 w-16 h-16 bg-white/10 rounded-full animate-float" style="animation-delay: 2s;"></div>
                    <div class="absolute top-1/2 right-8 w-12 h-12 bg-green-400/30 rounded-full animate-float" style="animation-delay: 4s;"></div>
                </div>
            @endif
        </div>
        
        <!-- Slider Navigation -->
        @if(isset($sliders) && $sliders->count() > 1)
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-3 z-20">
            @foreach($sliders as $index => $slider)
            <button class="slider-dot {{ $index === 0 ? 'active bg-white' : 'bg-white/50' }} w-4 h-4 rounded-full transition-all" onclick="goToSlide({{ $index }})"></button>
            @endforeach
        </div>
        @endif
        
        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 right-8 text-white animate-bounce">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
        </div>
    </section>

<!-- Latest Updates Section -->
<section class="py-10 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h2 class="text-4xl md:text-3xl font-bold text-gray-900 mb-4">{{ __('common.latest_updates') }}</h2>
            <div class="w-24 h-1 bg-gradient-to-r from-yellow-500 to-yellow-600 mx-auto mb-4"></div>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                {{ __('common.discover_opportunities') }}
            </p>
        </div>
        
        <!-- Tab Navigation -->
        <div class="flex justify-center mb-12">
            <div class="relative bg-gray-50 p-2 rounded-2xl shadow-inner">
                <div class="flex flex-wrap justify-center gap-2">
                    <button class="tab-btn active px-6 py-3 rounded-xl font-semibold text-sm transition-all duration-300" data-tab="opportunities">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0H8m8 0v2a2 2 0 01-2 2H10a2 2 0 01-2-2V6"/>
                            </svg>
                            {{ __('common.opportunities') }}
                        </span>
                    </button>
                    <button class="tab-btn px-6 py-3 rounded-xl font-semibold text-sm transition-all duration-300" data-tab="news">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m0 0V6a2 2 0 012-2h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            {{ __('common.news') }}
                        </span>
                    </button>
                    <button class="tab-btn px-6 py-3 rounded-xl font-semibold text-sm transition-all duration-300" data-tab="resources">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            {{ __('common.resources') }}
                        </span>
                    </button>
                    <button class="tab-btn px-6 py-3 rounded-xl font-semibold text-sm transition-all duration-300" data-tab="blogs">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                            </svg>
                            {{ __('common.blogs') }}
                        </span>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Opportunities Tab -->
            <div id="opportunities" class="tab-pane grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @if(isset($featured_content) && isset($featured_content['opportunities']) && count($featured_content['opportunities']) > 0)
                    @foreach($featured_content['opportunities']->take(6) as $opportunity)
                    <div class="group bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-green-300 overflow-hidden flex flex-col">
                        <!-- Header with Type Badge -->
                        <div class="bg-gradient-to-r {{ ['from-green-500 to-green-600', 'from-blue-500 to-blue-600', 'from-purple-500 to-purple-600', 'from-yellow-500 to-yellow-600', 'from-red-500 to-red-600', 'from-indigo-500 to-indigo-600'][($loop->index) % 6] }} px-4 py-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold text-white uppercase tracking-wider bg-green-800/30 px-2 py-1 rounded-full">
                                    {{ ucfirst($opportunity->type) }}
                                </span>
                                @if($opportunity->remote_allowed)
                                <span class="flex items-center bg-yellow-500/20 text-yellow-300 text-xs px-2 py-1 rounded-full">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ __('common.remote') }}
                                </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Content Section -->
                        <div class="flex-1 p-4">
                            <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-green-600 transition-colors line-clamp-2">
                                {{ $opportunity->title }}
                            </h3>
                            
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                {{ Str::limit($opportunity->description, 100) }}
                            </p>
                            
                            <!-- Details Icons -->
                            <div class="space-y-2 mb-4">
                                @if($opportunity->location)
                                <div class="flex items-center text-xs text-gray-500">
                                    <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    {{ Str::limit($opportunity->location, 25) }}
                                </div>
                                @endif
                                
                                <div class="flex items-center text-xs text-gray-500">
                                    <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ __('common.deadline') }}: {{ \Carbon\Carbon::parse($opportunity->application_deadline)->format('M j, Y') }}
                                </div>
                                
                                <div class="flex items-center text-xs font-medium text-yellow-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                    </svg>
                                    {{ \Carbon\Carbon::parse($opportunity->application_deadline)->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Button -->
                        <div class="px-4 pb-4">
                            <a href="{{ route('opportunities.show', $opportunity->slug) }}" 
                               class="w-full bg-gradient-to-r from-yellow-500 to-yellow-600 text-white text-center font-semibold py-2 rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-300 transform hover:scale-[1.02] shadow-md hover:shadow-lg flex items-center justify-center">
                                <span>{{ __('common.apply_now') }}</span>
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    @endforeach
                @else
                    <!-- Default content when no opportunities -->
                    <div class="col-span-full text-center py-12">
                        <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-green-100 to-green-200 rounded-2xl flex items-center justify-center">
                            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0H8m8 0v2a2 2 0 01-2 2H10a2 2 0 01-2-2V6"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('common.new_opportunities_coming') }}</h3>
                        <p class="text-gray-600 max-w-md mx-auto mb-6">{{ __('common.opportunities_coming_desc') }}</p>
                        @guest
                        <a href="{{ route('registration.volunteer.start') }}" 
                           class="inline-flex items-center bg-green-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                            {{ __('common.join_as_volunteer') }}
                        </a>
                        @endguest
                    </div>
                @endif
            </div>

            <!-- News Tab -->
            <div id="news" class="tab-pane hidden">
                @if(isset($recent_news) && $recent_news->count() > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($recent_news->take(6) as $news)
                    <article class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden hover:-translate-y-1 border border-gray-100">
                        <div class="h-48 bg-gradient-to-br from-gray-400 to-gray-600 relative"
                             @if($news->featured_image) style="background-image: url('{{ asset('storage/news/' . $news->featured_image) }}'); background-size: cover; background-position: center;" @endif>
                            <div class="absolute inset-0 bg-black/20"></div>
                            <div class="absolute top-4 right-4">
                                <span class="bg-black/20 backdrop-blur-sm text-white px-2 py-1 rounded-md text-xs">
                                    {{ optional($news->published_at)->format('M d') }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-3 hover:text-green-600 transition-colors line-clamp-2">
                                <a href="{{ route('news.public.show', $news->slug) }}">{{ $news->title }}</a>
                            </h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ Str::limit(strip_tags($news->excerpt ?: $news->content), 120) }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500">{{ optional($news->published_at)->format('M d, Y') }}</span>
                                <a href="{{ route('news.public.show', $news->slug) }}" 
                                   class="text-green-600 font-semibold hover:text-green-700 transition-colors text-sm">
                                    {{ __('common.read_more') }} →
                                </a>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>
                @else
                <div class="text-center py-20">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-3xl flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m0 0V6a2 2 0 012-2h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ __('common.no_news_available') }}</h3>
                    <p class="text-gray-600">{{ __('common.latest_news_updates') }}</p>
                </div>
                @endif
            </div>

            <!-- Resources Tab -->
            <div id="resources" class="tab-pane hidden">
                @if(isset($featured_content) && isset($featured_content['resources']) && count($featured_content['resources']) > 0)
                <div class="grid md:grid-cols-2 gap-6">
                    @foreach($featured_content['resources'] as $resource)
                    <div class="group bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-indigo-200 p-6">
                        <div class="flex items-start space-x-4">
                            <!-- Resource Icon -->
                            <div class="flex-shrink-0">
                                <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                            </div>
                            
                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between mb-3">
                                    <h3 class="text-lg font-bold text-gray-900 group-hover:text-indigo-600 transition-colors line-clamp-2">
                                        {{ $resource->title }}
                                    </h3>
                                    <span class="flex-shrink-0 text-xs bg-indigo-100 text-indigo-800 px-2 py-1 rounded-full font-medium ml-3">
                                        {{ ucfirst($resource->type ?? 'Resource') }}
                                    </span>
                                </div>
                                
                                <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ Str::limit($resource->description, 120) }}</p>
                                
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-4 text-xs text-gray-500">
                                        @if($resource->view_count)
                                        <div class="flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            {{ number_format($resource->view_count) }} {{ __('common.views') }}
                                        </div>
                                        @endif
                                        
                                        @if($resource->download_count)
                                        <div class="flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            {{ number_format($resource->download_count) }} {{ __('common.downloads') }}
                                        </div>
                                        @endif
                                    </div>
                                    
                                    @auth
                                        <a href="{{ route('resources.public.show', $resource->slug) }}" 
                                           class="inline-flex items-center text-indigo-600 font-semibold hover:text-indigo-700 transition-colors text-sm" 
                                           target="_blank">
                                            {{ __('common.view_resource') }}
                                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                        </a>
                                    @else
                                        <span class="text-gray-400 text-xs font-medium bg-gray-100 px-2 py-1 rounded-full">{{ __('common.login_required') }}</span>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-20">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-indigo-100 to-indigo-200 rounded-3xl flex items-center justify-center">
                        <svg class="w-12 h-12 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ __('common.no_resources_available') }}</h3>
                    <p class="text-gray-600">{{ __('common.training_materials_desc') }}</p>
                </div>
                @endif
            </div>

            <!-- Blogs Tab -->
            <div id="blogs" class="tab-pane hidden">
                @if(isset($featured_content) && isset($featured_content['blogs']) && count($featured_content['blogs']) > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($featured_content['blogs'] as $blog)
                    <article class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden hover:-translate-y-1 border border-gray-100">
                        <div class="h-48 bg-gradient-to-br from-gray-400 to-gray-600 relative"
                             @if($blog->featured_image) style="background-image: url('{{ asset('storage/blogs/' . $blog->featured_image) }}'); background-size: cover; background-position: center;" @endif>
                            <div class="absolute inset-0 bg-black/20"></div>
                            <div class="absolute top-4 right-4">
                                <span class="bg-black/20 backdrop-blur-sm text-white px-2 py-1 rounded-md text-xs">
                                    {{ optional($blog->published_at)->format('M d') }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-3 hover:text-green-600 transition-colors line-clamp-2">
                                <a href="{{ route('blog.public.show', $blog->slug) }}">{{ $blog->title }}</a>
                            </h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ Str::limit(strip_tags($blog->excerpt ?: $blog->content), 120) }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500">{{ optional($blog->published_at)->format('M d, Y') }}</span>
                                <a href="{{ route('blog.public.show', $blog->slug) }}" 
                                   class="text-green-600 font-semibold hover:text-green-700 transition-colors text-sm">
                                    {{ __('common.read_more') }} →
                                </a>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>
                @else
                <div class="text-center py-20">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-3xl flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ __('common.no_blog_posts') }}</h3>
                    <p class="text-gray-600">{{ __('common.inspiring_stories_desc') }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

    <!-- Features Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    {{ __('common.why_choose_au_vlp') }}
                </h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    {{ __('common.discover_build_impact') }}
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                @if(isset($page_sections) && count($page_sections) > 0)
                    @foreach($page_sections->take(4) as $index => $section)
                    <div class="group bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-100">
                        <div class="w-12 h-12 {{ ['bg-gradient-to-br from-green-500 to-green-600', 'bg-gradient-to-br from-yellow-400 to-yellow-500', 'bg-gradient-to-br from-blue-500 to-blue-600', 'bg-gradient-to-br from-purple-500 to-purple-600'][$index % 4] }} rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            @if($section->image)
                                <img src="{{ asset('storage/sections/' . $section->image) }}" alt="{{ $section->title }}" class="w-6 h-6 object-contain">
                            @else
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            @endif
                        </div>
                        @if($section->settings && isset($section->settings['link']) && $section->settings['link'])
                            <a href="{{ $section->settings['link'] }}" class="text-decoration-none">
                        @endif
                        <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-green-600 transition-colors">{{ $section->title }}</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">{{ $section->content }}</p>
                        @if($section->settings && isset($section->settings['link']) && $section->settings['link'])
                            </a>
                        @endif
                    </div>
                    @endforeach
                @else
                    <!-- Default Feature Cards -->
                    <div class="group bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-100">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <a href="{{ route('events.index') }}" class="text-decoration-none">
                            <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-green-600 transition-colors">{{ __('common.volunteer_opportunities_title') }}</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">{{ __('common.volunteer_opportunities_desc') }}</p>
                        </a>
                    </div>
                    
                    <div class="group bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-100">
                        <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                        <a href="{{ route('about') }}" class="text-decoration-none">
                            <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-green-600 transition-colors">{{ __('common.skill_development_title') }}</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">{{ __('common.skill_development_desc') }}</p>
                        </a>
                    </div>
                    
                    <div class="group bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-100">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <a href="{{ route('resources.index') }}" class="text-decoration-none">
                            <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-green-600 transition-colors">{{ __('common.pan_african_network_title') }}</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">{{ __('common.pan_african_network_desc') }}</p>
                        </a>
                    </div>
                    
                    <div class="group bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-100">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <a href="#" class="text-decoration-none">
                            <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-green-600 transition-colors">{{ __('common.impact_tracking_title') }}</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">{{ __('common.impact_tracking_desc') }}</p>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-16 gradient-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                <div class="group">
                    <div class="text-4xl lg:text-5xl font-bold text-white mb-3 group-hover:scale-110 transition-transform">
                        {{ isset($statistics['volunteers']) ? number_format($statistics['volunteers']) : '2.5K+' }}
                    </div>
                    <div class="text-lg text-gray-200">{{ __('common.active_volunteers') }}</div>
                </div>
                <div class="group">
                    <div class="text-4xl lg:text-5xl font-bold text-yellow-400 mb-3 group-hover:scale-110 transition-transform">
                        {{ isset($statistics['organizations']) ? number_format($statistics['organizations']) : '150+' }}
                    </div>
                    <div class="text-lg text-gray-200">{{ __('common.partner_organizations') }}</div>
                </div>
                <div class="group">
                    <div class="text-4xl lg:text-5xl font-bold text-white mb-3 group-hover:scale-110 transition-transform">
                        {{ isset($statistics['countries']) ? number_format($statistics['countries']) : '55' }}
                    </div>
                    <div class="text-lg text-gray-200">{{ __('common.african_countries') }}</div>
                </div>
                <div class="group">
                    <div class="text-4xl lg:text-5xl font-bold text-yellow-400 mb-3 group-hover:scale-110 transition-transform">
                        {{ isset($statistics['projects']) ? number_format($statistics['projects']) : '500+' }}
                    </div>
                    <div class="text-lg text-gray-200">{{ __('common.projects_completed') }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Actions Section for Guests -->
    @guest
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-3xl p-10">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    {{ __('common.ready_to_make_difference') }}
                </h2>
                <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                    {{ __('common.join_thousands_volunteers') }}
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
                    <a href="{{ route('registration.volunteer.start') }}" 
                       class="bg-green-600 text-white px-8 py-3 rounded-xl font-semibold text-lg hover:bg-green-700 transition-all hover-scale shadow-lg">
                        {{ __('common.join_as_volunteer') }}
                    </a>
                    <a href="{{ route('registration.organization.start') }}" 
                       class="bg-white text-green-600 border-2 border-green-600 px-8 py-3 rounded-xl font-semibold text-lg hover:bg-green-600 hover:text-white transition-all hover-scale">
                        {{ __('common.register_organization') }}
                    </a>
                </div>
                
                <!-- Login Section -->
                <div class="pt-6 border-t border-green-200">
                    <p class="text-gray-600 mb-3 text-sm">{{ __('common.already_have_account') }}</p>
                    <a href="{{ route('login') }}" 
                       class="inline-block border-2 border-green-600 text-green-600 px-6 py-2 rounded-lg font-semibold hover:bg-green-600 hover:text-white transition-all">
                        {{ __('common.sign_in_to_account') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endguest

    <!-- Newsletter Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-10 items-center">
                <!-- Social Media Section -->
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ __('common.follow_our_journey') }}</h3>
                    <p class="text-gray-600 mb-6">{{ __('common.stay_connected_desc') }}</p>
                    
                    <!-- Social Media Links -->
                    <div class="flex flex-wrap gap-3 mb-6">
                        <a href="https://twitter.com/AfricanUnion" target="_blank" rel="noopener noreferrer" 
                           class="flex items-center space-x-2 bg-white p-3 rounded-xl shadow-md hover:shadow-lg transition-all hover:-translate-y-1">
                            <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                </svg>
                            </div>
                            <span class="font-medium text-gray-900 text-sm">{{ __('common.twitter') }}</span>
                        </a>
                        
                        <a href="https://www.facebook.com/AfricanUnionCommission" target="_blank" rel="noopener noreferrer" 
                           class="flex items-center space-x-2 bg-white p-3 rounded-xl shadow-md hover:shadow-lg transition-all hover:-translate-y-1">
                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </div>
                            <span class="font-medium text-gray-900 text-sm">{{ __('common.facebook') }}</span>
                        </a>
                        
                        <a href="https://www.linkedin.com/company/african-union" target="_blank" rel="noopener noreferrer" 
                           class="flex items-center space-x-2 bg-white p-3 rounded-xl shadow-md hover:shadow-lg transition-all hover:-translate-y-1">
                            <div class="w-8 h-8 bg-blue-700 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </div>
                            <span class="font-medium text-gray-900 text-sm">{{ __('common.linkedin') }}</span>
                        </a>
                    </div>
                </div>

                <!-- Newsletter Subscription Section -->
                <div class="bg-white p-6 rounded-2xl shadow-lg">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ __('common.stay_updated') }}</h3>
                    <p class="text-gray-600 mb-4 text-sm">{{ __('common.newsletter_desc') }}</p>
                    
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <input type="email" name="email" placeholder="{{ __('common.enter_email') }}" required
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm">
                        </div>
                        
                        <div>
                            <input type="text" name="name" placeholder="{{ __('common.your_name_optional') }}"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm">
                        </div>
                        
                        <div class="space-y-2">
                            <p class="text-xs font-medium text-gray-700">{{ __('common.how_often_hear') }}</p>
                            <div class="flex flex-wrap gap-3">
                                <label class="flex items-center">
                                    <input type="radio" name="frequency" value="weekly" checked class="text-green-600 focus:ring-green-500">
                                    <span class="ml-2 text-xs text-gray-700">{{ __('common.weekly') }}</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="frequency" value="monthly" class="text-green-600 focus:ring-green-500">
                                    <span class="ml-2 text-xs text-gray-700">{{ __('common.monthly') }}</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="frequency" value="quarterly" class="text-green-600 focus:ring-green-500">
                                    <span class="ml-2 text-xs text-gray-700">{{ __('common.quarterly') }}</span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <input type="checkbox" name="consent" required class="mt-1 text-green-600 focus:ring-green-500">
                            <label class="ml-2 text-xs text-gray-600">
                                {{ __('common.newsletter_consent') }}
                            </label>
                        </div>
                        
                        <button type="submit" class="w-full bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors">
                            {{ __('common.subscribe_now') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Slider functionality
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.slider-dot');
    const totalSlides = slides.length;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            if (i === index) {
                slide.classList.remove('inactive');
                slide.classList.add('active');
            } else {
                slide.classList.remove('active');
                slide.classList.add('inactive');
            }
        });
        
        dots.forEach((dot, i) => {
            if (i === index) {
                dot.classList.add('active', 'bg-white');
                dot.classList.remove('bg-white/50');
            } else {
                dot.classList.remove('active', 'bg-white');
                dot.classList.add('bg-white/50');
            }
        });
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % totalSlides;
        showSlide(currentSlide);
    }

    window.goToSlide = function(index) {
        currentSlide = index;
        showSlide(currentSlide);
    }

    // Auto-advance slides every 8 seconds
    if (totalSlides > 1) {
        setInterval(nextSlide, 8000);
    }

    // Tab functionality
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetTab = btn.getAttribute('data-tab');
            
            // Remove active class from all tabs and panes
            tabBtns.forEach(b => {
                b.classList.remove('active');
            });
            tabPanes.forEach(pane => {
                pane.classList.add('hidden');
                pane.classList.remove('active');
            });
            
            // Add active class to clicked tab and corresponding pane
            btn.classList.add('active');
            const targetPane = document.getElementById(targetTab);
            if (targetPane) {
                targetPane.classList.remove('hidden');
                targetPane.classList.add('active');
            }
        });
    });

    // Initialize first tab as active
    const firstTab = document.querySelector('.tab-btn[data-tab="opportunities"]');
    if (firstTab) {
        firstTab.classList.add('active');
    }

    // Smooth scroll for anchor links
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

    // Add scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe sections for animation
    document.querySelectorAll('section').forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(20px)';
        section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(section);
    });
});
</script>
@endpush
@endsection