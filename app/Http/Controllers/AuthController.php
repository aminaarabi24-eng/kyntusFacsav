<?php
 
namespace App\Http\Controllers;
 
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
 
class AuthController extends Controller
{
    private const BOOTSTRAP_ADMIN_USERNAME = 'kyntus';
    private const BOOTSTRAP_ADMIN_PASSWORD = 'Htelgroupe';
 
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
 
        $key = 'login:' . Str::lower($request->username) . '|' . $request->ip();
 
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
 
            return back()->with('error', "Trop de tentatives. Réessayez dans {$seconds} secondes.");
        }
 
        try {
            $user = User::where('username', $request->username)->first();
        } catch (\Throwable $e) {
            $this->bootstrapAdmin();
            $user = User::where('username', $request->username)->first();
        }
 
        if (!$user && $this->bootstrapAdmin()) {
            $user = User::where('username', $request->username)->first();
        }
 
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
 
        $request->session()->regenerate();
 
        $request->session()->put([
            'is_authenticated' => true,
            'user_id'          => $user->id,
            'username'         => $user->username,
            'role'             => $user->role,
        ]);
 
        $user->forceFill([
            'last_login_at'      => now(),
            'current_session_id' => $request->session()->getId(),
            'last_activity_at'   => now(),
        ])->save();
 
        return redirect()->route('home');
    }
 
    private function bootstrapAdmin(): bool
    {
        $username = self::BOOTSTRAP_ADMIN_USERNAME;
        $password = self::BOOTSTRAP_ADMIN_PASSWORD;
 
        if ($username === '' || $password === '') {
            return false;
        }
 
        try {
            if (!Schema::hasTable('users') || !Schema::hasColumn('users', 'username')) {
                Artisan::call('migrate', ['--force' => true]);
            }
 
            if (User::where('role', User::ROLE_ADMIN)->exists()) {
                return false;
            }
 
            User::updateOrCreate(
                ['username' => $username],
                [
                    'name'      => $username,
                    'password'  => $password,
                    'role'      => User::ROLE_ADMIN,
                    'is_active' => true,
                ]
            );
 
            return true;
        } catch (\Throwable $e) {
            report($e);
 
            return false;
        }
    }
 
    public function logout(Request $request)
    {
        if ($userId = session('user_id')) {
            User::whereKey($userId)->update([
                'current_session_id' => null,
                'last_activity_at'   => null,
            ]);
        }
 
        $request->session()->invalidate();
        $request->session()->regenerateToken();
 
        return redirect()->route('login');
    }
}