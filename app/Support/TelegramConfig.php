<?php

namespace App\Support;

final class TelegramConfig
{
    /**
     * @return array{api_key: string, chat_id: string}|null
     */
    public static function resolve(string $configName): ?array
    {
        $config = config("telegram.{$configName}");

        if (! is_array($config)) {
            return null;
        }

        $apiKey = $config['api_key'] ?? null;
        $chatId = $config['chat_id'] ?? null;

        if (! is_string($apiKey) || $apiKey === ''
            || ! is_string($chatId) || $chatId === '') {
            return null;
        }

        return [
            'api_key' => $apiKey,
            'chat_id' => $chatId,
        ];
    }
}
