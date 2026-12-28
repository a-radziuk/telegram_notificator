<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NotificationEndpointTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'notifications.api_key' => 'test-api-key',
            'notifications.telegram_config' => 'alerts',
            'telegram.alerts.api_key' => 'endpoint-token',
            'telegram.alerts.chat_id' => '-321',
        ]);
    }

    public function test_post_notifications_sends_text_to_telegram(): void
    {
        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => true], 200),
        ]);

        $this->postJson('/api/notifications', [
            'text' => 'Deploy finished',
        ], [
            'X-API-Key' => 'test-api-key',
        ])
            ->assertOk()
            ->assertJson([
                'message' => 'Notification sent.',
            ]);

        Http::assertSent(function ($request): bool {
            return str_contains($request->url(), '/botendpoint-token/sendMessage')
                && $request['chat_id'] === '-321'
                && $request['text'] === 'Deploy finished';
        });
    }

    public function test_post_notifications_accepts_bearer_api_key(): void
    {
        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => true], 200),
        ]);

        $this->postJson('/api/notifications', [
            'text' => 'Bearer auth works',
        ], [
            'Authorization' => 'Bearer test-api-key',
        ])->assertOk();

        Http::assertSent(fn ($request) => $request['text'] === 'Bearer auth works');
    }

    public function test_post_notifications_rejects_missing_api_key(): void
    {
        Http::fake();

        $this->postJson('/api/notifications', [
            'text' => 'Should not send',
        ])
            ->assertUnauthorized()
            ->assertJson([
                'message' => 'Unauthorized.',
            ]);

        Http::assertNothingSent();
    }

    public function test_post_notifications_rejects_invalid_api_key(): void
    {
        Http::fake();

        $this->postJson('/api/notifications', [
            'text' => 'Should not send',
        ], [
            'X-API-Key' => 'wrong-key',
        ])->assertUnauthorized();

        Http::assertNothingSent();
    }

    public function test_post_notifications_requires_text(): void
    {
        Http::fake();

        $this->postJson('/api/notifications', [], [
            'X-API-Key' => 'test-api-key',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['text']);

        Http::assertNothingSent();
    }

    public function test_post_notifications_returns_error_when_telegram_send_fails(): void
    {
        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => false], 500),
        ]);

        $this->postJson('/api/notifications', [
            'text' => 'Will fail',
        ], [
            'X-API-Key' => 'test-api-key',
        ])
            ->assertStatus(502)
            ->assertJson([
                'message' => 'Failed to send Telegram notification.',
            ]);
    }
}
