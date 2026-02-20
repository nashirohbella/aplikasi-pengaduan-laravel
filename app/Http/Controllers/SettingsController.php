<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    // Tampil halaman profile
    public function profile()
    {
        $user = Auth::user();
        return view('settings.profile', compact('user'));
    }

    // Update profile user
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:15',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('settings.profile')->with('success', 'Profil berhasil diperbarui!');
    }

    // Tampil halaman ubah password
    public function changePassword()
    {
        return view('settings.change-password');
    }

    // Update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('settings.profile')->with('success', 'Password berhasil diubah!');
    }

    // Tampil halaman preference/pengaturan
    public function preferences()
    {
        $user = Auth::user();
        return view('settings.preferences', compact('user'));
    }

    // Update preferences
    public function updatePreferences(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'notification_email' => 'boolean',
            'theme' => 'in:light,dark,auto',
        ]);

        // Simpan ke session atau database jika ada column khusus
        session([
            'user_theme' => $request->theme ?? 'auto',
            'notification_email' => $request->has('notification_email'),
        ]);

        return redirect()->route('settings.preferences')->with('success', 'Preferensi berhasil diperbarui!');
    }
}
