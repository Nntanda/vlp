<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // Get the locale from session, fallback to config default
        $locale = Session::get('locale', config('app.locale'));
        
        // Ensure the locale is supported
        $supportedLocales = config('app.available_locales', ['en']);
        if (in_array($locale, $supportedLocales)) {
            // Set the app locale
            App::setLocale($locale);
            
            // Also set the config for this request to ensure consistency
            config(['app.locale' => $locale]);
            
            // Set the locale in the application instance to ensure it persists
            app()->setLocale($locale);
        }
        
        return $next($request);
    }
}