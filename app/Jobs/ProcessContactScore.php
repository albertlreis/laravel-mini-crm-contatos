<?php

namespace App\Jobs;

use App\Events\ContactScoreProcessed;
use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProcessContactScore implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $contactId) {}

    /**
     * @return void
     * @throws \Random\RandomException
     * @throws \Throwable
     */
    public function handle(): void
    {
        try {
            // Simulação de processamento pesado
            sleep(2);

            $contact = Contact::findOrFail($this->contactId);

            $score = random_int(0, 100);

            $contact->forceFill([
                'score' => $score,
                'processed_at' => now(),
            ])->save();

            ContactScoreProcessed::dispatch($contact);

        } catch (Throwable $e) {
            Log::error('Score process failed', [
                'contact_id' => $this->contactId,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
