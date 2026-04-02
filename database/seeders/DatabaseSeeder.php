<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Administrateur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name'      => 'Admin0',
            'nom'       => 'Ouedraogo',
            'prenom'    => 'Albert',
            'email'     => 'admin0@hopital.com',
            'password'  => Hash::make('12345678910'),
            'role'      => 'administrateur',
            'telephone' => '+226 77 08 54 84',
            'adresse'   => 'Ouagadougou',
            'sexe'      => 'Masculin',
        ]);

        Administrateur::create([
            'user_id' => $user->id,
        ]);
    }
}