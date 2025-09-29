@extends('layouts.app')

@php
    $currentLocale = session('locale', config('app.locale'));
    if ($currentLocale !== 'en') {
        app()->setLocale($currentLocale);
    }
    // Debug information
    $appLocale = app()->getLocale();
    $sessionLocale = session('locale');
    $configLocale = config('app.locale');
@endphp

@section('title', __('common.about_au_vlp_title'))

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
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
    }
    .animate-float { animation: float 8s ease-in-out infinite; }
    .hover-scale { transition: transform 0.3s ease; }
    .hover-scale:hover { transform: scale(1.05); }
    
    @keyframes slideInFromLeft {
        0% { opacity: 0; transform: translateX(-30px); }
        100% { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes slideInFromRight {
        0% { opacity: 0; transform: translateX(30px); }
        100% { opacity: 1; transform: translateX(0); }
    }
    
    .animate-slide-left { animation: slideInFromLeft 0.8s ease-out; }
    .animate-slide-right { animation: slideInFromRight 0.8s ease-out; }
</style>
@endpush

@section('content')
<div class="font-inter">
    <!-- Hero Banner Section -->
    <section class="relative h-[60vh] min-h-[400px] max-h-[500px] overflow-hidden gradient-bg">
        <div class="absolute inset-0 bg-black/20"></div>
        
        <!-- Floating Elements -->
        <div class="absolute top-16 left-8 w-24 h-24 bg-yellow-400/20 rounded-full animate-float"></div>
        <div class="absolute bottom-20 right-12 w-20 h-20 bg-white/10 rounded-full animate-float" style="animation-delay: 3s;"></div>
        <div class="absolute top-1/3 right-8 w-16 h-16 bg-green-400/30 rounded-full animate-float" style="animation-delay: 1.5s;"></div>
        <div class="absolute bottom-1/3 left-16 w-12 h-12 bg-yellow-300/25 rounded-full animate-float" style="animation-delay: 4s;"></div>
        
        <div class="relative z-10 h-full flex items-center justify-center">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="animate-slide-up">
                    <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
                        {{ __('common.about_au_vlp') }}
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-200 mb-8 max-w-3xl mx-auto leading-relaxed">
                        {{ __('common.empowering_africa_volunteerism') }}
                    </p>
                    <div class="w-24 h-1 bg-yellow-400 mx-auto rounded-full"></div>
                </div>
            </div>
        </div>
        
        <!-- Breadcrumb -->
        <div class="absolute bottom-6 left-6 text-white/80 text-sm">
            <div class="flex items-center space-x-2">
                <a href="{{ route('home') }}" class="hover:text-yellow-400 transition-colors">{{ __('common.home') }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-yellow-400">{{ __('common.about_us') }}</span>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Left Content -->
                <div class="animate-slide-left">
                    <div class="mb-8">
                        <span class="text-green-600 font-semibold text-sm uppercase tracking-wide">{{ __('common.our_purpose') }}</span>
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mt-3 mb-6">
                            {{ __('common.transforming_africa_unity') }}
                        </h2>
                        <div class="w-20 h-1 bg-gradient-to-r from-green-500 to-yellow-400 rounded-full"></div>
                    </div>
                    
                    <p class="text-lg text-gray-600 leading-relaxed mb-6">
                        {{ __('common.au_decision_text') }}
                    </p>
                    
                    <p class="text-gray-600 leading-relaxed mb-8">
                        {{ __('common.auc_believes_text') }}
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('registration.index') }}" 
                           class="bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition-all hover-scale text-center">
                            {{ __('common.join_our_mission') }}
                        </a>
                        <a href="{{ route('contact') }}" 
                           class="border-2 border-green-600 text-green-600 px-6 py-3 rounded-xl font-semibold hover:bg-green-600 hover:text-white transition-all text-center">
                            {{ __('common.get_in_touch') }}
                        </a>
                    </div>
                </div>
                
                <!-- Right Visual -->
                <div class="animate-slide-right">
                    <div class="relative">
                        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-3xl p-8 shadow-2xl">
                            <div class="grid grid-cols-2 gap-6 text-white">
                                <div class="text-center">
                                    <div class="text-3xl font-bold mb-2">55</div>
                                    <div class="text-sm opacity-90">{{ __('common.member_states') }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold mb-2">1.3B+</div>
                                    <div class="text-sm opacity-90">{{ __('common.people_served') }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold mb-2">2.5K+</div>
                                    <div class="text-sm opacity-90">{{ __('common.active_volunteers') }}</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold mb-2">500+</div>
                                    <div class="text-sm opacity-90">{{ __('common.projects_completed') }}</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Floating accent -->
                        <div class="absolute -top-6 -right-6 w-32 h-32 bg-yellow-400/20 rounded-full animate-float"></div>
                        <div class="absolute -bottom-6 -left-6 w-24 h-24 bg-green-400/20 rounded-full animate-float" style="animation-delay: 2s;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- VLP Functions Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-green-600 font-semibold text-sm uppercase tracking-wide">{{ __('common.platform_functions') }}</span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mt-3 mb-6">
                    {{ __('common.what_au_vlp_does') }}
                </h2>
                <div class="w-20 h-1 bg-gradient-to-r from-green-500 to-yellow-400 rounded-full mx-auto"></div>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto mt-6">
                    {{ __('common.vlp_overview_text') }}
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8 mb-12">
                <!-- Knowledge -->
                <div class="group bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">
                        {{ __('common.knowledge_hub') }}
                    </h3>
                    <p class="text-gray-600 leading-relaxed">{{ __('common.knowledge_hub_desc') }}</p>
                </div>
                
                <!-- Information -->
                <div class="group bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">
                        {{ __('common.information_gateway') }}
                    </h3>
                    <p class="text-gray-600 leading-relaxed">{{ __('common.information_gateway_desc') }}</p>
                </div>
                
                <!-- Connection -->
                <div class="group bg-white p-8 rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">
                        {{ __('common.connection_network') }}
                    </h3>
                    <p class="text-gray-600 leading-relaxed">{{ __('common.connection_network_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Need for VLP Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Left Content -->
                <div>
                    <span class="text-green-600 font-semibold text-sm uppercase tracking-wide">{{ __('common.platform_need') }}</span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mt-3 mb-6">
                        {{ __('common.need_for_vlp_title') }}
                    </h2>
                    <div class="w-20 h-1 bg-gradient-to-r from-green-500 to-yellow-400 rounded-full mb-8"></div>
                    
                    <p class="text-lg text-gray-600 leading-relaxed mb-6">
                        {{ __('common.african_landscape_text') }}
                    </p>
                    
                    <p class="text-gray-600 leading-relaxed mb-8">
                        {{ __('common.vlp_instrument_text') }}
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full mt-2"></div>
                            <p class="text-gray-600">{{ __('common.vlp_function_1') }}</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full mt-2"></div>
                            <p class="text-gray-600">{{ __('common.vlp_function_2') }}</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full mt-2"></div>
                            <p class="text-gray-600">{{ __('common.vlp_function_3') }}</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full mt-2"></div>
                            <p class="text-gray-600">{{ __('common.vlp_function_4') }}</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full mt-2"></div>
                            <p class="text-gray-600">{{ __('common.vlp_function_5') }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Right Image Section -->
                <div class="relative">
                    <div class="bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl p-2 shadow-xl">
                        <div class="bg-white rounded-2xl p-6 text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0H8m8 0v2a2 2 0 01-2 2H10a2 2 0 01-2-2V6"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ __('common.marketplace_initiatives') }}</h3>
                            <p class="text-gray-600 leading-relaxed">
                                {{ __('common.marketplace_desc') }}
                            </p>
                        </div>
                    </div>
                    <div class="absolute -top-4 -left-4 w-16 h-16 bg-yellow-400/30 rounded-full animate-float"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Continental Platform Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Left Image/Visual -->
                <div class="relative">
                    <div class="bg-gradient-to-br from-blue-100 to-blue-200 rounded-3xl p-2 shadow-xl">
                        <div class="bg-white rounded-2xl p-6 text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ __('common.continental_integration') }}</h3>
                            <p class="text-gray-600 leading-relaxed">
                                {{ __('common.continental_integration_desc') }}
                            </p>
                        </div>
                    </div>
                    <div class="absolute -bottom-4 -right-4 w-16 h-16 bg-green-400/30 rounded-full animate-float" style="animation-delay: 2s;"></div>
                </div>

                <!-- Right Content -->
                <div>
                    <span class="text-blue-600 font-semibold text-sm uppercase tracking-wide">{{ __('common.continental_vision') }}</span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mt-3 mb-6">
                        {{ __('common.continental_vlp_title') }}
                    </h2>
                    <div class="w-20 h-1 bg-gradient-to-r from-blue-500 to-green-400 rounded-full mb-8"></div>
                    
                    <p class="text-lg text-gray-600 leading-relaxed mb-6">
                        {{ __('common.continental_vlp_text') }}
                    </p>

                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-white text-sm font-bold">1</span>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ __('common.continental_standards_title') }}</h4>
                                <p class="text-gray-600">{{ __('common.continental_standards_desc') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-white text-sm font-bold">2</span>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ __('common.online_platform_title') }}</h4>
                                <p class="text-gray-600">{{ __('common.online_platform_desc') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-white text-sm font-bold">3</span>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ __('common.technical_support_title') }}</h4>
                                <p class="text-gray-600">{{ __('common.technical_support_desc') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-20 gradient-bg relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-10 left-10 w-32 h-32 border-2 border-white rounded-full"></div>
            <div class="absolute bottom-20 right-16 w-24 h-24 border-2 border-yellow-400 rounded-full"></div>
            <div class="absolute top-1/2 right-1/4 w-16 h-16 border border-white rounded-full"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <span class="text-green-200 font-semibold text-sm uppercase tracking-wide">{{ __('common.our_impact') }}</span>
                <h2 class="text-4xl md:text-5xl font-bold text-white mt-3 mb-6">
                    {{ __('common.creating_lasting_change') }}
                </h2>
                <div class="w-20 h-1 bg-yellow-400 rounded-full mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center group">
                    <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div class="text-3xl font-bold text-white mb-2">50K+</div>
                    <div class="text-green-200 text-sm">{{ __('common.people_educated') }}</div>
                </div>
                
                <div class="text-center group">
                    <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <div class="text-3xl font-bold text-white mb-2">25K+</div>
                    <div class="text-green-200 text-sm">{{ __('common.lives_improved') }}</div>
                </div>
                
                <div class="text-center group">
                    <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </div>
                    <div class="text-3xl font-bold text-white mb-2">15K+</div>
                    <div class="text-green-200 text-sm">{{ __('common.trees_planted') }}</div>
                </div>
                
                <div class="text-center group">
                    <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div class="text-3xl font-bold text-white mb-2">200+</div>
                    <div class="text-green-200 text-sm">{{ __('common.communities_reached') }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-3xl p-12 border border-green-200">
                <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                    {{ __('common.ready_africa_future') }}
                </h2>
                
                <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto leading-relaxed">
                    {{ __('common.individual_organization_desc') }}
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
                    <a href="{{ route('registration.volunteer.start') }}" 
                       class="bg-green-600 text-white px-8 py-4 rounded-xl font-semibold text-lg hover:bg-green-700 transition-all hover-scale shadow-lg">
                        {{ __('common.start_volunteering') }}
                    </a>
                    <a href="{{ route('events.index') }}" 
                       class="bg-white text-green-600 border-2 border-green-600 px-8 py-4 rounded-xl font-semibold text-lg hover:bg-green-600 hover:text-white transition-all hover-scale">
                        {{ __('common.browse_opportunities') }}
                    </a>
                </div>
                
                <!-- Contact Info -->
                <div class="pt-8 border-t border-green-200">
                    <p class="text-gray-600 mb-4">{{ __('common.have_questions') }}</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center text-sm">
                        <a href="mailto:info@au-vlp.org" class="flex items-center justify-center text-green-600 hover:text-green-700 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            info@au-vlp.org
                        </a>
                        <a href="tel:+251115530300" class="flex items-center justify-center text-green-600 hover:text-green-700 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            +251 11 553 0300
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partnership Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="text-green-600 font-semibold text-sm uppercase tracking-wide">{{ __('common.our_partners') }}</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-3 mb-6">
                    {{ __('common.collaborating_impact') }}
                </h2>
                <div class="w-20 h-1 bg-gradient-to-r from-green-500 to-yellow-400 rounded-full mx-auto"></div>
            </div>
            
            <!-- Partner Categories -->
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center group">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('common.government_agencies') }}</h3>
                    <p class="text-gray-600 text-sm">{{ __('common.government_agencies_desc') }}</p>
                </div>
                
                <div class="text-center group">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('common.ngos_civil_society') }}</h3>
                    <p class="text-gray-600 text-sm">{{ __('common.ngos_civil_society_desc') }}</p>
                </div>
                
                <div class="text-center group">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0H8m8 0v2a2 2 0 01-2 2H10a2 2 0 01-2-2V6"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ __('common.private_sector') }}</h3>
                    <p class="text-gray-600 text-sm">{{ __('common.private_sector_desc') }}</p>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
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
    document.querySelectorAll('section').forEach((section, index) => {
        if (index > 0) { // Skip hero section
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            section.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
            observer.observe(section);
        }
    });

    // Staggered animation for cards
    const cards = document.querySelectorAll('.group');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
        
        const cardObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });
        
        cardObserver.observe(card);
    });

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
});
</script>
@endpush
@endsection