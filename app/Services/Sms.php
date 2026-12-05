<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * SMS through whatever provider is set in .env. The default "log" driver only writes to the log.
 * The "http" driver posts api_key, sender_id, number and message; adjust it to the chosen provider.
 */
class Sms
{
    public function send(string $number, string $message): void
    {
        $config = config('services.sms');

        if (($config['driver'] ?? 'log') !== 'http' || empty($config['url'])) {
            Log::info('SMS (not sent, log driver)', compact('number', 'message'));

            return;
        }

        Http::asForm()->timeout(8)->post($config['url'], [
            'api_key' => $config['key'],
            'sender_id' => $config['sender'],
            'number' => $number,
            'message' => $message,
        ])->throw();
    }
}
