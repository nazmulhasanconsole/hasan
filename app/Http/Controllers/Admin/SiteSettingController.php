<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;

class SiteSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Default to the main Site Settings (Global) page
        return redirect()->route('admin.settings.global');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.settings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'key' => 'required|string|max:255|unique:site_settings',
            'value' => 'required|string',
            'type' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
        ]);

        SiteSetting::create($validated);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Site setting created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SiteSetting $setting)
    {
        return view('admin.settings.show', compact('setting'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SiteSetting $setting)
    {
        return view('admin.settings.edit', compact('setting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SiteSetting $setting)
    {
        $validated = $request->validate([
            'key' => 'required|string|max:255|unique:site_settings,key,' . $setting->id,
            'value' => 'required|string',
            'type' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
        ]);

        $setting->update($validated);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Site setting updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SiteSetting $setting)
    {
        $setting->delete();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Site setting deleted successfully.');
    }

    /**
     * Show global settings page.
     */
    public function global()
    {
        $settings = SiteSetting::query()->pluck('value', 'key');
        
        return view('admin.settings.global', compact('settings'));
    }

    /**
     * Show email settings page.
     */
    public function email()
    {
        $settings = SiteSetting::query()->pluck('value', 'key');
        
        return view('admin.settings.email', compact('settings'));
    }

    /**
     * Show plugins settings page.
     */
    public function plugins()
    {
        $settings = SiteSetting::query()->pluck('value', 'key');
        
        return view('admin.settings.plugins', compact('settings'));
    }

    /**
     * Persist posted settings key/value pairs.
     */
    public function save(Request $request)
    {
        $data = $request->except(['_token']);

        foreach ($data as $key => $value) {
            // Normalize checkbox true/false to 1/0
            if ($value === 'on') {
                $value = 1;
            }

            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => is_array($value) ? json_encode($value) : $value]
            );
        }

        return back()->with('success', 'Settings saved successfully.');
    }
}
