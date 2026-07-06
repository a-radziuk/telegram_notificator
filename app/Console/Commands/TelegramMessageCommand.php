<?php

namespace App\Console\Commands;

use App\Services\TelegramNotifier;
use App\Support\TelegramConfig;
use Illuminate\Console\Command;

class TelegramMessageCommand extends Command
{
    protected $signature = 'telegram:message {configName : Named Telegram config under config/telegram/} {message : Message text to send}';

    protected $description = 'Send a Telegram message using a named config profile';

    public function handle(TelegramNotifier $notifier): int
    {
        $configName = $this->argument('configName');
        $message = $this->argument('message');

        if (TelegramConfig::resolve($configName) === null) {
            $this->error("Telegram config [{$configName}] is missing or incomplete. Expected config/telegram/{$configName}.php with api_key and chat_id.");

            return self::FAILURE;
        }

        if (! $notifier->sendMessage($configName, $message)) {
            $this->error("Failed to send Telegram message using config [{$configName}].");

            return self::FAILURE;
        }

        $this->info("Telegram message sent using config [{$configName}].");

        return self::SUCCESS;
    }
}
