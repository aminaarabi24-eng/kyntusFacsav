<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    /**
     * Liste des utilisateurs + formulaire de création.
     */
    public function index()
    {
        $users = User::orderByRaw("role = 'admin' DESC")
            ->orderBy('username')
            ->get();

        return view('admin-users', [
            'users' => $users,
            'meId'  => (int) session('user_id'),
        ]);
    }

    /**
     * Crée un profil utilisateur (nom d'utilisateur + mot de passe).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'username' => [
                'required', 'string', 'min:3', 'max:60',
                'regex:/^[A-Za-z0-9._-]+$/',
                'unique:users,username',
            ],
            'password' => 'required|string|min:8|max:100',
            'role'     => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_USER])],
        ], [
            'username.regex'    => "Le nom d'utilisateur accepte seulement lettres, chiffres, . _ -",
            'username.unique'   => "Ce nom d'utilisateur existe déjà.",
            'username.min'      => "Le nom d'utilisateur doit contenir au moins 3 caractères.",
            'password.min'      => 'Le mot de passe doit contenir au moins 8 caractères.',
        ]);

        User::create([
            'name'      => $data['username'],
            'username'  => $data['username'],
            'password'  => $data['password'],
            'role'      => $data['role'],
            'is_active' => true,
        ]);

        return back()->with('success', "Utilisateur « {$data['username']} » créé.");
    }

    /**
     * Change le rôle (Admin / Utilisateur).
     */
    public function updateRole(Request $request, User $user)
    {
        if ($this->isMe($user)) {
            return back()->with('error', 'Vous ne pouvez pas modifier votre propre rôle.');
        }

        $data = $request->validate([
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_USER])],
        ]);

        $user->update(['role' => $data['role']]);

        return back()->with('success', "Rôle de « {$user->username} » mis à jour.");
    }

    /**
     * Active / désactive un compte.
     */
    public function toggle(User $user)
    {
        if ($this->isMe($user)) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $user->update(['is_active' => !$user->is_active]);

        return back()->with(
            'success',
            $user->is_active
                ? "Compte « {$user->username} » activé."
                : "Compte « {$user->username} » désactivé."
        );
    }

    /**
     * Nouveau mot de passe.
     */
    public function resetPassword(Request $request, User $user)
    {
        $data = $request->validate([
            'password' => 'required|string|min:8|max:100',
        ], [
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        ]);

        $user->update(['password' => $data['password']]);

        return back()->with('success', "Mot de passe de « {$user->username} » modifié.");
    }

    /**
     * Libère la session d'un compte (déconnecte le poste qui l'utilise).
     */
    public function releaseSession(User $user)
    {
        if ($this->isMe($user)) {
            return back()->with('error', 'Vous ne pouvez pas libérer votre propre session.');
        }

        $user->forceFill([
            'current_session_id' => null,
            'last_activity_at'   => null,
        ])->save();

        return back()->with('success', "Session de « {$user->username} » libérée.");
    }

    /**
     * Supprime un utilisateur.
     */
    public function destroy(User $user)
    {
        if ($this->isMe($user)) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $name = $user->username ?? $user->name;
        $user->delete();

        return back()->with('success', "Utilisateur « {$name} » supprimé.");
    }

    private function isMe(User $user): bool
    {
        return (int) $user->id === (int) session('user_id');
    }
}