<?php

use App\Models\Translation;
use Illuminate\Support\Facades\Cache;

if (! function_exists('translate')) {
    function translate(string $key, ?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        // Cache translations for speed
        $translations = Cache::remember("translations_{$locale}", 60, function () use ($locale) {
            return Translation::where('locale', $locale)
                ->pluck('value', 'key')
                ->toArray();
        });

        return $translations[$key] ?? $key; // fallback to key if not found
    }
}
