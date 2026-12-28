<?php

namespace App\Http\Controllers;

use App\Services\TelegramNotifier;
use App\Support\TelegramConfig;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function store(Request $request, TelegramNotifier $notifier): JsonResponse
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:4096'],
        ]);

        $configName = (string) config('notifications.telegram_config', 'alerts');

        if (TelegramConfig::resolve($configName) === null) {
            return response()->json([
                'message' => 'Telegram is not configured.',
            ], 503);
        }

        if (! $notifier->sendMessage($configName, $validated['text'])) {
            return response()->json([
                'message' => 'Failed to send Telegram notification.',
            ], 502);
        }

        return response()->json([
            'message' => 'Notification sent.',
        ]);
    }
}
