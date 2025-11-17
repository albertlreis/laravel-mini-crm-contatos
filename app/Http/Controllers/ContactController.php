<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Http\Resources\ContactResource;
use App\Jobs\ProcessContactScore;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ContactController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $contacts = Contact::query()
            ->orderByDesc('id')
            ->paginate($request->get('per_page', 15))
            ->appends($request->query());

        return ContactResource::collection($contacts);
    }

    /**
     * @param \App\Http\Requests\StoreContactRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreContactRequest $request): JsonResponse
    {
        $contact = Contact::create($request->validated());

        return (new ContactResource($contact))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * @param \App\Models\Contact $contact
     * @return \App\Http\Resources\ContactResource
     */
    public function show(Contact $contact): ContactResource
    {
        return new ContactResource($contact);
    }

    /**
     * @param \App\Http\Requests\UpdateContactRequest $request
     * @param \App\Models\Contact $contact
     * @return \App\Http\Resources\ContactResource
     */
    public function update(UpdateContactRequest $request, Contact $contact): ContactResource
    {
        $contact->update($request->validated());
        return new ContactResource($contact);
    }

    /**
     * @param \App\Models\Contact $contact
     * @return \Illuminate\Http\Response
     */
    public function destroy(Contact $contact): Response
    {
        $contact->delete();
        return response()->noContent();
    }

    /**
     * @param \App\Models\Contact $contact
     * @return \Illuminate\Http\JsonResponse
     */
    public function processScore(Contact $contact): JsonResponse
    {
        ProcessContactScore::dispatch($contact->id)->onQueue('contacts');

        return response()->json([
            'status' => 'queued',
            'contact' => new ContactResource($contact),
        ]);
    }
}
