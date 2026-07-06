<?php

namespace App\Services;

use App\Support\TelegramConfig;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramNotifier
{
    public function sendMessage(string $configName, string $text): bool
    {
        $config = TelegramConfig::resolve($configName);

        if ($config === null) {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->connectTimeout(5)
                ->post("https://api.telegram.org/bot{$config['api_key']}/sendMessage", [
                    'chat_id' => $config['chat_id'],
                    'text' => $text,
                ]);

            if (! $response->successful()) {
                Log::warning('Telegram sendMessage failed', [
                    'config' => $configName,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $exception) {
            Log::warning('Telegram sendMessage exception', [
                'config' => $configName,
                'message' => $exception->getMessage(),
            ]);

            return false;
        }
    }
}
