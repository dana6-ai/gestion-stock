<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Supprimer les utilisateurs sans truncate (respect des clés étrangères)
        DB::table('users')->delete();
        
        // Admin
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@admin.com',
            'role' => 'admin',
            'telephone' => '+243 812 345 678',
            'adresse' => 'Kinshasa, RDC',
            'password' => Hash::make('password123'),
        ]);

        // Utilisateur simple
        User::create([
            'name' => 'Jean Mukendi',
            'email' => 'user@user.com',
            'role' => 'user',
            'telephone' => '+243 812 345 679',
            'adresse' => 'Lubumbashi, RDC',
            'password' => Hash::make('password123'),
        ]);

        $this->command->info('✅ 2 utilisateurs créés !');
        $this->command->info('👑 Admin: admin@admin.com / password123');
        $this->command->info('👤 User: user@user.com / password123');
    }
}
