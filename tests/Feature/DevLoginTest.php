<?php

use App\Models\User;
use App\Services\ApiTokenService;

it('shows the developer login page to guests', function (): void {
    $this->get(route('dev.login'))
        ->assertOk()
        ->assertSee('Sign in')
        ->assertSee('Developer access');
});

it('signs a developer in', function (): void {
    $user = User::factory()->create();

    $this->post(route('dev.login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('dev.login'));

    $this->assertAuthenticatedAs($user);
});

it('rejects invalid credentials', function (): void {
    $user = User::factory()->create();

    $this->post(route('dev.login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('lists the signed-in developers tokens by name', function (): void {
    $user = User::factory()->create();
    $user->createToken('local-dev');
    $user->createToken('ci-pipeline');

    $this->actingAs($user)
        ->get(route('dev.login'))
        ->assertOk()
        ->assertSee('local-dev')
        ->assertSee('ci-pipeline')
        ->assertSee('2 of '.ApiTokenService::MAX_TOKENS);
});

it('requires a name to create a token', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('dev.tokens.store'), ['name' => ''])
        ->assertSessionHasErrors('name');

    expect($user->tokens()->count())->toBe(0);
});

it('creates a token and flashes the plaintext once', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('dev.tokens.store'), ['name' => 'local-dev'])
        ->assertRedirect(route('dev.login'))
        ->assertSessionHas('new_token')
        ->assertSessionHas('new_token_name', 'local-dev');

    expect($user->tokens()->count())->toBe(1)
        ->and($user->tokens()->first()->name)->toBe('local-dev');

    $this->get(route('dev.login'))
        ->assertOk()
        ->assertSee('New token')
        ->assertSee('Copy token');
});

it('revokes a token owned by the developer', function (): void {
    $user = User::factory()->create();
    $token = $user->createToken('revoke-me')->accessToken;

    $this->actingAs($user)
        ->delete(route('dev.tokens.destroy', $token->id))
        ->assertRedirect(route('dev.login'))
        ->assertSessionHas('status', 'Token revoked.');

    expect($user->tokens()->count())->toBe(0);
});

it('does not revoke another developers token', function (): void {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $token = $other->createToken('private')->accessToken;

    $this->actingAs($user)
        ->delete(route('dev.tokens.destroy', $token->id))
        ->assertNotFound();

    expect($other->tokens()->count())->toBe(1);
});

it('enforces the five token limit', function (): void {
    $user = User::factory()->create();

    foreach (range(1, ApiTokenService::MAX_TOKENS) as $index) {
        $user->createToken('token-'.$index);
    }

    $this->actingAs($user)
        ->post(route('dev.tokens.store'), ['name' => 'one-too-many'])
        ->assertSessionHasErrors('name');

    expect($user->tokens()->count())->toBe(ApiTokenService::MAX_TOKENS);
});

it('signs the developer out', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('dev.logout'))
        ->assertRedirect(route('dev.login'));

    $this->assertGuest();
});

it('requires a bearer token to query api routes', function (): void {
    $this->getJson('/api/v1/payments')->assertUnauthorized();
});

it('accepts a bearer token on api routes', function (): void {
    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withHeader('Authorization', 'Bearer '.$token)
        ->getJson('/api/v1/payments')
        ->assertOk();
});

it('returns not found for other web requests', function (): void {
    $this->get('/dashboard')->assertNotFound();
});
