<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Schema;

it('requires authentication to subscribe', function (): void
{
    $response = $this->postJson(route('push.subscribe'), []);

    $response->assertRedirect(route('login'));
});

it('stores a push subscription for the user', function (): void
{
    if (! Schema::hasTable('push_subscriptions')) {
        $this->markTestSkipped('push_subscriptions table not migrated');
    }

    $user = User::factory()->create();

    $payload = [
        'endpoint' => 'https://example.com/endpoint/123',
        'content_encoding' => 'aesgcm',
        'keys' => [
            'p256dh' => 'BFAKEP256DH',
            'auth' => 'FAKEAUTH',
        ],
    ];

    $response = $this->actingAs($user)->postJson(route('push.subscribe'), $payload);

    $response->assertSuccessful();

    $this->assertDatabaseHas('push_subscriptions', [
        'user_id' => $user->id,
        'endpoint' => $payload['endpoint'],
    ]);
});

it('deletes a push subscription for the user', function (): void
{
    if (! Schema::hasTable('push_subscriptions')) {
        $this->markTestSkipped('push_subscriptions table not migrated');
    }

    $user = User::factory()->create();

    // First create one
    $this->actingAs($user)->postJson(route('push.subscribe'), [
        'endpoint' => 'https://example.com/endpoint/abc',
        'content_encoding' => 'aesgcm',
        'keys' => [
            'p256dh' => 'BFAKEP256DH2',
            'auth' => 'FAKEAUTH2',
        ],
    ])->assertSuccessful();

    $this->assertDatabaseHas('push_subscriptions', [
        'user_id' => $user->id,
        'endpoint' => 'https://example.com/endpoint/abc',
    ]);

    // Then delete
    $this->actingAs($user)->deleteJson(route('push.unsubscribe'), [
        'endpoint' => 'https://example.com/endpoint/abc',
    ])->assertSuccessful();

    $this->assertDatabaseMissing('push_subscriptions', [
        'user_id' => $user->id,
        'endpoint' => 'https://example.com/endpoint/abc',
    ]);
});
