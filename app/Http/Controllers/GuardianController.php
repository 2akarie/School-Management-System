<?php

namespace App\Http\Controllers;

use App\Models\Guardian;
use Illuminate\Http\Request;

class GuardianController extends Controller
{
    public function update(Request $request, Guardian $guardian)
    {
        $validated = $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'phone'        => 'required|string|max:50',
            'email'        => 'nullable|email|max:255',
            'relationship' => 'nullable|string|max:100',
            'address'      => 'nullable|string|max:500',
        ]);

        $guardian->update($validated);

        return redirect()->back()->with('success', "Guardian {$guardian->first_name} {$guardian->last_name} details updated successfully.");
    }
}
