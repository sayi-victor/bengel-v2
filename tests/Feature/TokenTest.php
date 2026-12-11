<?php

use App\Models\User;
use App\Services\ApiTokenService;
use Laravel\Sanctum\Sanctum;

it('lists the current users tokens', function (): void {
    $user = User::factory()->create();
    $user->createToken('first');
    $user->createToken('second');

    Sanctum::actingAs($user);

    $this->getJson('/api/v1/tokens')
        ->assertOk()
        ->assertJsonPath('meta.count', 2)
        ->assertJsonPath('meta.limit', ApiTokenService::MAX_TOKENS)
        ->assertJsonCount(2, 'data')
        ->assertJsonMissingPath('data.0.token');
});

it('creates a token', function (): void {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/tokens', ['name' => 'ci'])
        ->assertCreated()
        ->assertJsonPath('data.name', 'ci')
        ->assertJsonPath('meta.count', 1);

    expect($response->json('data.token'))->toBeString()
        ->and($user->tokens()->count())->toBe(1);
});

it('enforces the five token limit', function (): void {
    $user = User::factory()->create();

    foreach (range(1, ApiTokenService::MAX_TOKENS) as $index) {
        $user->createToken('token-'.$index);
    }

    Sanctum::actingAs($user);

    $this->postJson('/api/v1/tokens', ['name' => 'one-too-many'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('name');

    expect($user->tokens()->count())->toBe(ApiTokenService::MAX_TOKENS);
});

it('revokes a token owned by the user', function (): void {
    $user = User::factory()->create();
    $token = $user->createToken('revoke-me');

    Sanctum::actingAs($user);

    $this->deleteJson('/api/v1/tokens/'.$token->accessToken->id)
        ->assertOk()
        ->assertJsonPath('success', true);

    expect($user->tokens()->count())->toBe(0);
});

it('does not revoke another users token', function (): void {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $token = $other->createToken('private');

    Sanctum::actingAs($user);

    $this->deleteJson('/api/v1/tokens/'.$token->accessToken->id)
        ->assertNotFound();

    expect($other->tokens()->count())->toBe(1);
});
