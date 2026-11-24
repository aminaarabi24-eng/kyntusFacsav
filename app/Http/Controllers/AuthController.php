<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('is_authenticated')) {
            return redirect()->route('home');
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $validUsername = 'SAV';
        $validPassword = '250920';

        if (
            $request->username === $validUsername &&
            $request->password === $validPassword
        ) {
            $request->session()->regenerate();

            $request->session()->put([
                'is_authenticated' => true,
                'username' => $request->username,
            ]);

            return redirect()->route('home');
        }

        return back()->with(
            'error',
            "Nom d'utilisateur ou mot de passe incorrect !"
        );
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
