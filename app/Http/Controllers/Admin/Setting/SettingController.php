<?php

namespace App\Http\Controllers\Admin\Setting;
use App\Http\Controllers\Controller;


use App\Http\Requests\StoreSettingRequest;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function header_setting()
    {
        $settings = Setting::where('key', 'header_settings')->first();
        if ($settings) {
            $settings = json_decode($settings->value, true);
        } else {
            $settings = [
                'siteTitle' => '',
                'location' => '',
                'phone' => '',
                'email' => '',
                'post' => '',
            ];
        }
        return view('admin.settings.header', compact('settings'));
    }

    public function header_setting_update(Request $request)
    {
        $request->validate([
            'siteTitle' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'post' => 'required|string|max:255',
        ]);

        // insert the data as json
        Setting::updateOrCreate(
            // except _token from request
            ['key' => 'header_settings'],
            ['value' => json_encode($request->except('_token'))]
        );

        return redirect()->back()->with('success', 'Header settings updated successfully.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function hero_setting()
    {
        $settings = Setting::where('key', 'hero_settings')->first();
        if ($settings) {
            $settings = json_decode($settings->value, true);
        } else {
            $settings = [];
        }
        return view('admin.settings.hero', compact('settings'));
    }

    public function hero_setting_update(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'headline' => 'required|string|max:255',
            'boldtext' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'buttonfirsttitle' => 'required|string|max:100',
            'buttonsecondtitle' => 'required|string|max:100',
            'buttonfirstlink' => 'required|url|max:255',
            'buttonsecondlink' => 'required|url|max:255',
            'heroimage' => 'nullable|image|max:2048', // max 2MB
        ]);

        // if the validation input not match with validator then return back with errors
        if ($request->fails()) {
            return redirect()->back()->withErrors($request)->withInput();
        }
        $data = $request->except(['_token']);
        // Handle file upload if a new image is provided
        if ($request->hasFile('heroimage')) {
            $imageName = time() . '_' . uniqid() . '.' . $request->heroimage->extension();
            $request->heroimage->move(public_path('images/settings'), $imageName);

            $data['heroimage'] = $imageName;
        } else {
            // Retain the existing image if no new image is uploaded
            $existingSetting = Setting::where('key', 'hero_settings')->first();
            if ($existingSetting) {
                $existingData = json_decode($existingSetting->value, true);
                if (isset($existingData['heroimage'])) {
                    $data['heroimage'] = $existingData['heroimage'];    
                }
            }
        }

        // Update the settings in the database
        Setting::updateOrCreate(
            ['key' => 'hero_settings'],
            ['value' => json_encode($data)]
        );

        return redirect()->back()->with('success', 'Hero settings updated successfully.');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function social_media_link()
    {
        $settings = Setting::where('key', 'social_media')->first();
        if ($settings) {
            $settings = json_decode($settings->value, true);
        } else {
            $settings = [];
        }
        return view('admin.settings.social_media', compact('settings'));
    }

    /**
     * Display the specified resource.
     */
    public function social_media_link_update(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'facebook' => 'required|url|max:255',
            'twitter' => 'required|url|max:255',
            'instagram' => 'required|url|max:255',
            'linkedin' => 'required|url|max:255',
            'tiktok' => 'required|url|max:255',
            'google_map' => 'nullable|string',
        ]);
        $data = $request->except(['_token']);
        // Update the settings in the database
        Setting::updateOrCreate(
            ['key' => 'social_media'],
            ['value' => json_encode($data)]
        );

        return redirect()->back()->with('success', 'Social media settings updated successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Setting $setting)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSettingRequest $request, Setting $setting)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Setting $setting)
    {
        //
    }
}
