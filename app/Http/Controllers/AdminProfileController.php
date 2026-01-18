<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminProfileController extends Controller
{
    public function edit()
    {
        $profile = Auth::user()->profile ?? new Profile();
        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'bio' => 'nullable|string',
            'title' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|url',
            'about' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $profile = Auth::user()->profile ?? new Profile(['user_id' => Auth::id()]);

        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('profiles', 'public');
            $validated['profile_image'] = $path;
            // Also copy the uploaded image to public/img/amel.jpg for homepage use
            try {
                $content = Storage::disk('public')->get($path);
                // Ensure directory exists
                if (!file_exists(public_path('img'))) {
                    mkdir(public_path('img'), 0755, true);
                }
                file_put_contents(public_path('img/amel.jpg'), $content);
            } catch (\Exception $e) {
                // If copying fails, continue silently (profile still saved)
            }
        }

        $profile->fill($validated);
        $profile->save();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Profil berhasil diperbarui');
    }
}
