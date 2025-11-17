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

    /**
     * @return \Illuminate\Broadcasting\Channel
     */
    public function broadcastOn(): Channel
    {
        return new Channel('contacts.' . $this->contact->id);
    }

    /**
     * @return array
     */
    public function broadcastWith(): array
    {
        return (new ContactResource($this->contact))->toArray(request());
    }
}
