<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        return view('profile', ['title' => 'Profile', 'user' => $user]);
    }

    /**
     * Update the user's profile.
     */
    public function update(Request $request)
    {
        $user = $request->user();
        $oldEmail = $user->email;
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Store the new avatar
            $avatar = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $avatar;
        }

        $user->update($data);

        // Jika email berubah, logout user
        if ($oldEmail !== $request->email) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')
                           ->with('success', 'Email berhasil diubah. Silakan login kembali dengan email baru Anda.');
        }

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui!');
    }
}
