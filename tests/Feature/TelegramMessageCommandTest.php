<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TelegramMessageCommandTest extends TestCase
{
    public function test_command_sends_message_with_named_config(): void
    {
        config([
            'telegram.alerts.api_key' => 'cmd-token',
            'telegram.alerts.chat_id' => '-123',
        ]);

        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => true], 200),
        ]);

        $this->artisan('telegram:message', [
            'configName' => 'alerts',
            'message' => 'Deployment finished',
        ])
            ->assertSuccessful()
            ->expectsOutput('Telegram message sent using config [alerts].');

        Http::assertSent(fn ($request) => $request['text'] === 'Deployment finished');
    }

    public function test_command_fails_for_unknown_config(): void
    {
        $this->artisan('telegram:message', [
            'configName' => 'unknown',
            'message' => 'Hello',
        ])
            ->assertFailed()
            ->expectsOutputToContain('Telegram config [unknown] is missing or incomplete');
    }
}
