<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    /**
     * Show settings form.
     */
    public function index(Request $request)
    {
        return view('settings', ['title' => 'Settings', 'user' => $request->user()]);
    }

    /**
     * Update email and/or password.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'email' => ['required','email','max:255','unique:users,email,'.$user->id],
            'current_password' => ['nullable','string'],
            'password' => ['nullable','string','min:4','confirmed'],
        ]);

        $changingEmail = isset($data['email']) && $data['email'] !== $user->email;
        $changingPassword = !empty($data['password']);

        // If changing email or password require current password verification
        if ($changingEmail || $changingPassword) {
            if (empty($data['current_password']) || !Hash::check($data['current_password'], $user->getAuthPassword())) {
                return back()->withErrors(['current_password' => 'Current password incorrect.']);
            }
        }

        // If changing password, assign plain value and model will hash it
        if ($changingPassword) {
            $user->password = $data['password']; // User model casts to hashed
        }

        // Update email if changed
        if ($changingEmail) {
            $user->email = $data['email'];
        }
        $user->save();

        // Redirect to profile with success message
        return redirect()->route('profile')->with('status', 'Settings updated successfully.');
    }
}
