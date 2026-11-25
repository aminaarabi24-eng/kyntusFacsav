<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('is_authenticated') || !session('user_id')) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter d\'abord.');
        }

        $user = User::find(session('user_id'));

        // Compte supprimé ou désactivé par l'admin : déconnexion immédiate
        if (!$user || !$user->is_active) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', "Votre compte n'est plus actif.");
        }

        // Une seule session par compte : si la session en base n'est plus celle-ci
        // (connexion depuis un autre poste, ou session libérée par l'admin), on déconnecte.
        // On ne touche PAS à la base ici, sinon on effacerait la session de l'autre poste.
        if ($user->current_session_id !== $request->session()->getId()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with(
                'error',
                'Votre session a été fermée : ce compte est utilisé sur un autre poste.'
            );
        }

        // Rafraîchit l'activité (au maximum une fois par minute)
        if (!$user->last_activity_at || $user->last_activity_at->lt(now()->subMinute())) {
            $user->forceFill(['last_activity_at' => now()])->saveQuietly();
        }

        // Le rôle suit toujours la base de données
        $request->session()->put('role', $user->role);

        return $next($request);
    }
}