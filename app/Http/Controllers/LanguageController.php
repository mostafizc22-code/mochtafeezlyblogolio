<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch($locale): RedirectResponse
    {
        // Validate available locales
        if (! in_array($locale, ['en', 'bn', 'ar'])) {
            abort(400, 'Unsupported language');
        }

        // Store in session
        Session::put('locale', $locale);

        // Apply immediately
        App::setLocale($locale);

        return redirect()->back();
    }
}
