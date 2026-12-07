<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('authenticates a user and returns a Sanctum token', function () {
    $user = User::factory()->create([
        'email' => 'koussay@example.com',
        'password' => 'password',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'koussay@example.com',
        'password' => 'password',
        'device_name' => 'pest-test',
    ]);

    $response->assertOk()
        ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']]);
});

it('rejects invalid credentials', function () {
    User::factory()->create([
        'email' => 'koussay@example.com',
        'password' => 'password',
    ]);

    $this->postJson('/api/login', [
        'email' => 'koussay@example.com',
        'password' => 'wrong-password',
        'device_name' => 'pest-test',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

it('logs out an authenticated user and revokes token', function () {
    $user = User::factory()->create();
    $token = $user->createToken('pest-test')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/logout')
        ->assertNoContent();

    expect($user->tokens()->count())->toBe(0);
});

it('returns 401 when logging out without a token', function () {
    $this->postJson('/api/logout')->assertUnauthorized();
});
