<!-- Top Navigation Bar Component -->
<div class="bg-white border-b border-gray-200 text-sm font-inter">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-12">
            <!-- Language Selection -->
            <div class="flex items-center space-x-4 text-gray-600">
                @php
                    $currentLocale = session('locale', config('app.locale'));
                    // Force set the app locale for this view
                    if ($currentLocale !== 'en') {
                        app()->setLocale($currentLocale);
                    }
                @endphp
                <a href="{{ route('language.set', 'en') }}" 
                   class="hover:text-green-600 transition-colors {{ $currentLocale === 'en' ? 'font-medium text-green-600' : '' }}">
                   {{ __('common.english') }}
                </a>
                <span class="text-gray-300">|</span>
                <a href="{{ route('language.set', 'fr') }}" 
                   class="hover:text-green-600 transition-colors {{ $currentLocale === 'fr' ? 'font-medium text-green-600' : '' }}">
                   {{ __('common.french') }}
                </a>
                <span class="text-gray-300">|</span>
                <a href="{{ route('language.set', 'pt') }}" 
                   class="hover:text-green-600 transition-colors {{ $currentLocale === 'pt' ? 'font-medium text-green-600' : '' }}">
                   {{ __('common.portuguese') }}
                </a>
                <span class="text-gray-300">|</span>
                <a href="{{ route('language.set', 'ar') }}" 
                   class="hover:text-green-600 transition-colors {{ $currentLocale === 'ar' ? 'font-medium text-green-600' : '' }}">
                   {{ __('common.arabic') }}
                </a>
            </div>
            
            <!-- Auth Buttons -->
            <div class="flex items-center space-x-4">
                <a href="{{ route('login') }}" class="bg-yellow-300 text-black px-4 py-1.5 rounded-lg font-medium hover:bg-yellow-400 transition-colors">
                    {{ __('common.login') }}
                </a>
                <a href="{{ route('registration.index') }}" class="bg-red-600 text-white px-4 py-1.5 rounded-lg font-medium hover:bg-red-700 transition-colors">
                    {{ __('common.register') }}
                </a>
            </div>
        </div>
    </div>
</div>