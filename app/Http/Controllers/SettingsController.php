<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        // Fetch any data needed for the settings page
        return view('index');
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        // Validate and update the user's settings
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            // Add other validation rules as needed
        ]);

        $user->update($request->only('name', 'email'));

        return redirect()->route('settings.index')->with('success', 'Settings updated successfully.');
    }



}
