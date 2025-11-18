<?php

namespace App\Observers;

use App\Models\Contact;
use Illuminate\Support\Facades\Log;
use Throwable;

class ContactObserver
{
    /**
     * Normaliza o número de telefone removendo tudo que não for dígito.
     */
    public function saving(Contact $contact): void
    {
        if (!empty($contact->phone)) {
            $contact->phone = preg_replace('/\D+/', '', $contact->phone);
        }
    }

    /**
     * Loga a criação do contato no canal "contact".
     */
    public function created(Contact $contact): void
    {
        try {
            Log::channel('contact')->info('Contact created', [
                'id' => $contact->id,
                'email' => $contact->email,
            ]);
        } catch (Throwable) {
            Log::info('Contact created', [
                'id' => $contact->id,
                'email' => $contact->email,
            ]);
        }
    }
}
