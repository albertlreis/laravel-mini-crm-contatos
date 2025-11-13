<?php

namespace App\Observers;

use App\Models\Contact;
use Illuminate\Support\Facades\Log;

class ContactObserver
{
    public function saving(Contact $contact): void
    {
        // Normaliza telefone: apenas dígitos
        $contact->phone = preg_replace('/\D+/', '', (string) $contact->phone);
    }

    public function created(Contact $contact): void
    {
        Log::info('Contact created', ['id' => $contact->id, 'email' => $contact->email]);
    }
}
