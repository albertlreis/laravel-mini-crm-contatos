<?php

namespace App\Jobs;

use App\Events\ContactScoreProcessed;
use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessContactScore implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Contact $contact) {}

    public function handle(): void
    {
        // Simula carga pesada
        sleep(2);

        $score = random_int(0, 100);
        $this->contact->forceFill([
            'score' => $score,
            'processed_at' => now(),
        ])->save();

        ContactScoreProcessed::dispatch($this->contact);
    }
}
