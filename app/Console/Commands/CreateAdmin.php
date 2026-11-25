<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {username? : Nom d\'utilisateur de l\'admin}';

    protected $description = 'Crée (ou réinitialise) un compte administrateur';

    public function handle(): int
    {
        $username = $this->argument('username') ?: $this->ask('Nom d\'utilisateur');

        if (!$username || !preg_match('/^[A-Za-z0-9._-]{3,60}$/', $username)) {
            $this->error('Nom invalide (3 à 60 caractères : lettres, chiffres, . _ -).');

            return self::FAILURE;
        }

        $password = $this->secret('Mot de passe (8 caractères minimum)');

        if (!$password || strlen($password) < 8) {
            $this->error('Mot de passe trop court.');

            return self::FAILURE;
        }

        if ($password !== $this->secret('Confirmez le mot de passe')) {
            $this->error('Les mots de passe ne correspondent pas.');

            return self::FAILURE;
        }

        $user = User::where('username', $username)->first();

        if ($user) {
            $user->update([
                'password'  => $password,
                'role'      => User::ROLE_ADMIN,
                'is_active' => true,
            ]);

            $this->info("Compte « {$username} » mis à jour : administrateur actif, nouveau mot de passe.");

            return self::SUCCESS;
        }

        User::create([
            'name'      => $username,
            'username'  => $username,
            'password'  => $password,
            'role'      => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->info("Administrateur « {$username} » créé.");

        return self::SUCCESS;
    }
}
