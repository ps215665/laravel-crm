<?php

namespace App\Services;

use App\Repositories\Interfaces\ContactRepositoryInterface;
use App\Models\Contact;

class ContactService
{
    public function __construct(private ContactRepositoryInterface $contactRepository) {}

    public function getAllContacts(int $perPage = 15)
    {
        return $this->contactRepository->paginate($perPage);
    }

    public function getContactById(int $id)
    {
        return Contact::with(['company', 'leads', 'deals', 'tasks'])->findOrFail($id);
    }

    public function createContact(array $data): Contact
    {
        return $this->contactRepository->create($data);
    }

    public function updateContact(int $id, array $data): Contact
    {
        return $this->contactRepository->update($id, $data);
    }

    public function deleteContact(int $id): bool
    {
        return $this->contactRepository->delete($id);
    }

    public function searchContacts(string $query, int $perPage = 15)
    {
        return $this->contactRepository->search($query, $perPage);
    }

    public function getByCompany(int $companyId, int $perPage = 15)
    {
        return $this->contactRepository->getByCompany($companyId, $perPage);
    }
}
