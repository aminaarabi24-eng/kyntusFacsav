<?php
 
namespace Database\Seeders;
 
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
 
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;
 
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            [
                'username' => 'kyntus',
                'name'     => 'kyntus',
                'password' => 'Htelgroupe!2026!',
                'role'     => 'admin',
            ],
            [
                'username' => 'mohammed',
                'name'     => 'mohammed',
                'password' => '123456789',
                'role'     => 'manager',
            ],
            [
                'username' => 'amina',
                'name'     => 'amina',
                'password' => '12345678',
                'role'     => 'user',
            ],
        ];
 
        foreach ($accounts as $acc) {
            User::updateOrCreate(
                ['username' => $acc['username']],
                [
                    'name'               => $acc['name'],
                    'password'           => $acc['password'], // Hashé automatiquement par le cast 'hashed' dans User.php
                    'role'               => $acc['role'],
                    'is_active'          => true,
                    'current_session_id' => null,
                    'last_activity_at'   => null,
                ]
            );
        }
    }
}