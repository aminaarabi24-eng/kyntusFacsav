<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('is_authenticated') && session('user_id')) {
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

        // 5 essais par minute pour un même utilisateur et une même adresse IP
        $key = 'login:' . Str::lower($request->username) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->with('error', "Trop de tentatives. Réessayez dans {$seconds} secondes.");
        }

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            RateLimiter::hit($key, 60);

            return back()->with(
                'error',
                "Nom d'utilisateur ou mot de passe incorrect !"
            );
        }

        if (!$user->is_active) {
            return back()->with(
                'error',
                "Ce compte est désactivé. Contactez l'administrateur."
            );
        }

        RateLimiter::clear($key);

        // Une seule session par compte : vérification + prise de la session de façon atomique
        $inUse = DB::transaction(function () use ($user, $request) {
            $fresh = User::lockForUpdate()->find($user->id);

            if ($fresh->isInUseElsewhere($request->session()->getId())) {
                return true;
            }

            $request->session()->regenerate();

            $fresh->forceFill([
                'last_login_at'      => now(),
                'current_session_id' => $request->session()->getId(),
                'last_activity_at'   => now(),
            ])->save();

            return false;
        });

        if ($inUse) {
            return back()->with(
                'error',
                "Ce compte est déjà utilisé sur un autre poste. Déconnectez-vous de l'autre poste, "
                . "ou réessayez dans " . User::SESSION_TIMEOUT_MINUTES . " minutes. "
                . "Vous pouvez aussi demander à l'administrateur de libérer la session."
            );
        }

        $request->session()->put([
            'is_authenticated' => true,
            'user_id'          => $user->id,
            'username'         => $user->username,
            'role'             => $user->role,
        ]);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        // Libère le compte (seulement si la session en base est bien celle-ci)
        if ($userId = session('user_id')) {
            User::where('id', $userId)
                ->where('current_session_id', $request->session()->getId())
                ->update([
                    'current_session_id' => null,
                    'last_activity_at'   => null,
                ]);
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}