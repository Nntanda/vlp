<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switchLanguage(Request $request, $locale)
    {
        // Define supported locales
        $supportedLocales = config('app.available_locales', ['en']);
        
        // Check if the requested locale is supported
        if (in_array($locale, $supportedLocales)) {
            // Store the locale in session
            Session::put('locale', $locale);
            Session::save(); // Force save session immediately
            
            // Also set it for the current request
            App::setLocale($locale);
        }
        
        // Redirect back to the previous page
        return redirect()->back();
    }
}