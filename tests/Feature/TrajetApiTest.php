<?php

use App\Models\Preference;
use App\Models\Trajet;
use App\Models\User;
use App\Models\Ville;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('lists villes and preferences with trajets count', function () {
    $ville = Ville::factory()->create(['nom' => 'Tunis', 'slug' => 'tunis']);
    $preference = Preference::factory()->create(['nom' => 'Non-fumeur', 'slug' => 'non-fumeur']);
    $trajet = Trajet::factory()->create(['ville_id' => $ville->id]);
    $trajet->preferences()->attach($preference);

    $this->getJson('/api/villes')
        ->assertOk()
        ->assertJsonPath('data.0.slug', 'tunis')
        ->assertJsonPath('data.0.trajets_count', 1);

    $this->getJson('/api/preferences')
        ->assertOk()
        ->assertJsonPath('data.0.slug', 'non-fumeur')
        ->assertJsonPath('data.0.trajets_count', 1);
});

it('lists available trajets and filters by ville and preference', function () {
    $tunis = Ville::factory()->create(['nom' => 'Tunis', 'slug' => 'tunis']);
    $sfax = Ville::factory()->create(['nom' => 'Sfax', 'slug' => 'sfax']);
    $nonFumeur = Preference::factory()->create(['nom' => 'Non-fumeur', 'slug' => 'non-fumeur']);

    $trajetTunis = Trajet::factory()->create(['ville_id' => $tunis->id, 'disponible' => true]);
    $trajetTunis->preferences()->attach($nonFumeur);

    Trajet::factory()->create(['ville_id' => $sfax->id, 'disponible' => true]);
    Trajet::factory()->create(['ville_id' => $tunis->id, 'disponible' => false]);

    $this->getJson('/api/trajets')
        ->assertOk()
        ->assertJsonCount(2, 'data');

    $this->getJson('/api/trajets?ville=tunis&preference=non-fumeur')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $trajetTunis->id);
});

it('shows a single trajet and returns 404 when missing', function () {
    $trajet = Trajet::factory()->create();

    $this->getJson("/api/trajets/{$trajet->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $trajet->id);

    $this->getJson('/api/trajets/99999')
        ->assertNotFound();
});

it('requires authentication to create, update, or delete a trajet', function () {
    $trajet = Trajet::factory()->create();

    $this->postJson('/api/trajets', [])->assertUnauthorized();
    $this->putJson("/api/trajets/{$trajet->id}", [])->assertUnauthorized();
    $this->deleteJson("/api/trajets/{$trajet->id}")->assertUnauthorized();
});

it('creates a trajet with valid data and returns 422 on invalid data', function () {
    $user = User::factory()->create();
    $ville = Ville::factory()->create();
    $preference = Preference::factory()->create();

    Sanctum::actingAs($user);

    $this->postJson('/api/trajets', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['ville_id', 'titre', 'description', 'point_rdv', 'prix_place', 'places_disponibles', 'date_depart']);

    $response = $this->postJson('/api/trajets', [
        'ville_id' => $ville->id,
        'titre' => 'Tunis -> Sidi Bouzid',
        'description' => 'Départ matinal confortable',
        'point_rdv' => 'Station Bab Alioua',
        'prix_place' => 18.5,
        'places_disponibles' => 3,
        'date_depart' => now()->addDays(2)->toDateTimeString(),
        'preferences' => [$preference->id],
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.titre', 'Tunis -> Sidi Bouzid')
        ->assertJsonPath('data.conducteur.id', $user->id)
        ->assertJsonCount(1, 'data.preferences');
});

it('allows only the owner to update or delete a trajet', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $trajet = Trajet::factory()->create(['user_id' => $owner->id]);

    Sanctum::actingAs($otherUser);
    $this->putJson("/api/trajets/{$trajet->id}", ['titre' => 'Piraté'])->assertForbidden();
    $this->deleteJson("/api/trajets/{$trajet->id}")->assertForbidden();

    Sanctum::actingAs($owner);
    $this->putJson("/api/trajets/{$trajet->id}", ['titre' => 'Titre mis à jour'])
        ->assertOk()
        ->assertJsonPath('data.titre', 'Titre mis à jour');

    $this->deleteJson("/api/trajets/{$trajet->id}")->assertNoContent();
    expect(Trajet::find($trajet->id))->toBeNull();
});
