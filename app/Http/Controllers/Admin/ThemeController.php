<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Theme;

class ThemeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $themes = Theme::all();
        
        return view('admin.themes.index', compact('themes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.themes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'version' => 'nullable|string|max:50',
            'author' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        Theme::create($validated);

        return redirect()->route('admin.themes.index')
            ->with('success', 'Theme created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Theme $theme)
    {
        return view('admin.themes.show', compact('theme'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Theme $theme)
    {
        return view('admin.themes.edit', compact('theme'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Theme $theme)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'version' => 'nullable|string|max:50',
            'author' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $theme->update($validated);

        return redirect()->route('admin.themes.index')
            ->with('success', 'Theme updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Theme $theme)
    {
        $theme->delete();

        return redirect()->route('admin.themes.index')
            ->with('success', 'Theme deleted successfully.');
    }

    /**
     * Activate a theme.
     */
    public function activate(Theme $theme)
    {
        // Deactivate all other themes
        Theme::where('status', 'active')->update(['status' => 'inactive']);
        
        // Activate the selected theme
        $theme->update(['status' => 'active']);

        return redirect()->route('admin.themes.index')
            ->with('success', 'Theme activated successfully.');
    }

    /**
     * Upload HTML theme.
     */
    public function uploadHtml(Request $request)
    {
        $validated = $request->validate([
            'html_file' => 'required|file|mimes:html,htm|max:2048',
            'theme_name' => 'required|string|max:255',
        ]);

        // Handle HTML theme upload logic here
        
        return redirect()->route('admin.themes.index')
            ->with('success', 'HTML theme uploaded successfully.');
    }
}
