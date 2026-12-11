<?php

use App\Models\Payment;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

beforeEach(function (): void {
    Sanctum::actingAs(User::factory()->create());
});

it('returns paginated payments', function (): void {
    Payment::factory()->count(20)->create();

    $this->getJson('/api/v1/payments')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('meta.total', 20)
        ->assertJsonPath('meta.per_page', 10)
        ->assertJsonPath('meta.last_page', 2)
        ->assertJsonCount(10, 'data');
});

it('filters payments between a start and end time', function (): void {
    Payment::factory()->create(['paid_at' => now()->subDays(30)]);
    $recent = Payment::factory()->create(['paid_at' => now()->subDay()]);

    $this->getJson('/api/v1/payments?start='.now()->subDays(7)->toDateString().'&end='.now()->toDateString())
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $recent->id);
});

it('rejects an end time before the start time', function (): void {
    $this->getJson('/api/v1/payments?start='.now()->toDateString().'&end='.now()->subDay()->toDateString())
        ->assertUnprocessable()
        ->assertJsonValidationErrors('end');
});

it('shows a payment', function (): void {
    $payment = Payment::factory()->create();

    $this->getJson('/api/v1/payments/show/'.$payment->id)
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.id', $payment->id);
});

it('returns not found for a missing payment', function (): void {
    $this->getJson('/api/v1/payments/show/999')
        ->assertNotFound()
        ->assertJsonPath('success', false);
});
