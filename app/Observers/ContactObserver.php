<?php

namespace App\Observers;

use App\Models\Contact;
use Illuminate\Support\Facades\Log;

class ContactObserver
{
    /**
     * @param \App\Models\Contact $contact
     * @return void
     */
    public function saving(Contact $contact): void
    {
        $contact->phone = preg_replace('/\D+/', '', $contact->phone);
    }

    /**
     * @param \App\Models\Contact $contact
     * @return void
     */
    public function created(Contact $contact): void
    {
        Log::channel('contact')->info('Contact created', [
            'id' => $contact->id,
            'email' => $contact->email,
        ]);
    }
}
