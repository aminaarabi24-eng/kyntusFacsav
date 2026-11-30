<?php
 
namespace Database\Seeders;
 
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
 
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;
 
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'kyntus'],
            [
                'name'      => 'kyntus',
                'password'  => 'Htelgroupe',
                'role'      => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );
    }
}