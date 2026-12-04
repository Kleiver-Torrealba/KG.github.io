<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Mostrar pantalla de bienvenida
    public function showWelcome()
    {
        $user = Auth::user();
        return view('auth.welcome-profile', compact('user'));
    }

    // Subir foto de perfil
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();
        $path = $request->file('foto')->store('perfiles', 'public');
        $user->foto = $path;
        $user->save();

        return match((int)$user->role_id) {
            1  => redirect()->route('admin.dashboard')->with('success', 'Foto actualizada.'),
            99 => redirect()->route('dev.panel')->with('success', 'Foto actualizada.'),
            default => redirect()->route('vendedor.dashboard')->with('success', 'Foto actualizada.'),
        };
    }
}
