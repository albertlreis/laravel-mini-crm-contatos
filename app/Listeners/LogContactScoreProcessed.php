<?php

namespace App\Listeners;

use App\Events\ContactScoreProcessed;
use Illuminate\Support\Facades\Log;

class LogContactScoreProcessed
{
    public function handle(ContactScoreProcessed $event): void
    {
        $data = [
            'id'    => $event->contact->id,
            'email' => $event->contact->email,
            'score' => $event->contact->score,
            'ts'    => now()->toIso8601String(),
        ];

        // Usa canal dedicado para gravar em storage/logs/contact.log
        Log::channel('contact')->info('Contact score processed', $data);
    }
}
