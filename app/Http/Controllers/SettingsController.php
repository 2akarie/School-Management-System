<?php

namespace App\Http\Controllers;

use App\Models\SchoolSetting;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function index(): Response
    {
        $settings = SchoolSetting::first();

        return Inertia::render('Settings/Index', [
            'settings' => $settings,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'currency_code' => 'required|string|max:10',
            'currency_symbol' => 'required|string|max:10',
            'address' => 'nullable|string|max:500',
        ]);

        $settings = SchoolSetting::firstOrCreate([]);
        $settings->update($validated);

        return redirect()->back()->with('success', 'School settings updated successfully.');
    }
}
