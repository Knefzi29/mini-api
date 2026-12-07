<?php

namespace Database\Seeders;

use App\Models\Preference;
use App\Models\Trajet;
use App\Models\User;
use App\Models\Ville;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $conducteur1 = User::factory()->create([
            'name' => 'Koussay Nefzi',
            'email' => 'koussay@example.com',
            'password' => 'password',
        ]);

        $conducteur2 = User::factory()->create([
            'name' => 'Conducteur Deux',
            'email' => 'conducteur@example.com',
            'password' => 'password',
        ]);

        $villes = collect([
            ['nom' => 'Tunis', 'slug' => 'tunis'],
            ['nom' => 'Sidi Bouzid', 'slug' => 'sidi-bouzid'],
            ['nom' => 'Sfax', 'slug' => 'sfax'],
            ['nom' => 'Sousse', 'slug' => 'sousse'],
        ])->map(fn (array $v) => Ville::create($v));

        $preferences = collect([
            ['nom' => 'Non-fumeur', 'slug' => 'non-fumeur'],
            ['nom' => 'Bagages acceptés', 'slug' => 'bagages-acceptes'],
            ['nom' => 'Climatisation', 'slug' => 'climatisation'],
            ['nom' => 'Animaux interdits', 'slug' => 'animaux-interdits'],
            ['nom' => 'Musique', 'slug' => 'musique'],
        ])->map(fn (array $p) => Preference::create($p));

        $trajets = Trajet::factory(12)
            ->recycle([$conducteur1, $conducteur2])
            ->recycle($villes)
            ->create();

        foreach ($trajets as $trajet) {
            $trajet->preferences()->attach(
                $preferences->random(rand(1, 3))->pluck('id')->all()
            );
        }
    }
}
