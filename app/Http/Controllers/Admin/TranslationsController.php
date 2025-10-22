<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Translation;
use Illuminate\Http\Request;

class TranslationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $translations = Translation::orderBy('key')->get()->groupBy('key');
        $locales = config('app.available_locales');

        return view('admin.translations.index', compact('translations', 'locales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.translations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
        ]);

        foreach (config('app.available_locales') as $locale) {
            $value = $request->input("value_{$locale}");
            if ($value) {
                Translation::updateOrCreate(
                    ['key' => $request->key, 'locale' => $locale],
                    ['value' => $value]
                );
            }
        }

        cache()->flush();

        return back()->with('success', 'New translation added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Translation $translation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Translation $translation)
    {
        return view('admin.translations.edit', compact('translation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Translation $translation)
    {
        foreach ($request->translations as $key => $langs) {
            foreach ($langs as $locale => $value) {
                Translation::updateOrCreate(
                    ['key' => $key, 'locale' => $locale],
                    ['value' => $value]
                );
            }
        }

        cache()->flush();

        return back()->with('success', 'Translations updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Translation $translation)
    {
        $translation->delete();

        return redirect()->route('admin.translations.index')->with('success', 'Translation deleted successfully.');
    }
}
