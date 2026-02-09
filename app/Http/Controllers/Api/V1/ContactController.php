<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Http\Resources\ContactResource;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ContactController extends Controller
{
    public function __construct(private ContactService $contactService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = $request->input('per_page', 15);

        if ($request->has('search')) {
            $contacts = $this->contactService->searchContacts($request->search, $perPage);
        } elseif ($request->has('company_id')) {
            $contacts = $this->contactService->getByCompany($request->company_id, $perPage);
        } else {
            $contacts = $this->contactService->getAllContacts($perPage);
        }

        return ContactResource::collection($contacts);
    }

    public function store(StoreContactRequest $request): JsonResponse
    {
        $contact = $this->contactService->createContact($request->validated());

        return response()->json([
            'message' => 'Contact created successfully',
            'data' => new ContactResource($contact->load('company')),
        ], 201);
    }

    public function show(int $id): ContactResource
    {
        return new ContactResource($this->contactService->getContactById($id));
    }

    public function update(StoreContactRequest $request, int $id): JsonResponse
    {
        $contact = $this->contactService->updateContact($id, $request->validated());

        return response()->json([
            'message' => 'Contact updated successfully',
            'data' => new ContactResource($contact->load('company')),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->contactService->deleteContact($id);
        return response()->json(['message' => 'Contact deleted successfully']);
    }
}
