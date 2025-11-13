<?php

namespace App\Events;

use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ContactScoreProcessed implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public function __construct(public Contact $contact) {}

    public function broadcastOn(): Channel
    {
        // Canal público por contato
        return new Channel('contacts.' . $this->contact->id);
    }

    public function broadcastAs(): string
    {
        return 'ContactScoreProcessed';
    }

    public function broadcastWith(): array
    {
        // Envia payload serializado conforme Resource
        return (new ContactResource($this->contact))->resolve();
    }
}
