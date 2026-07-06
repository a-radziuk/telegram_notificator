<?php

namespace Tests\Unit;

use App\Services\TelegramNotifier;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TelegramNotifierTest extends TestCase
{
    public function test_send_message_posts_to_telegram_api(): void
    {
        config([
            'telegram.alerts.api_key' => 'unit-test-token',
            'telegram.alerts.chat_id' => '-999',
        ]);

        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => true], 200),
        ]);

        $this->assertTrue(app(TelegramNotifier::class)->sendMessage('alerts', 'Hello from test'));

        Http::assertSent(function ($request): bool {
            return str_contains($request->url(), '/botunit-test-token/sendMessage')
                && $request['chat_id'] === '-999'
                && $request['text'] === 'Hello from test';
        });
    }

    public function test_send_message_returns_false_when_config_is_missing(): void
    {
        Http::fake();

        $this->assertFalse(app(TelegramNotifier::class)->sendMessage('missing', 'Hello'));

        Http::assertNothingSent();
    }
}
