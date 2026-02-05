<?php

namespace App\Services;

use App\Repositories\Interfaces\CompanyRepositoryInterface;
use App\Models\Company;

class CompanyService
{
    public function __construct(private CompanyRepositoryInterface $companyRepository) {}

    public function getAllCompanies(int $perPage = 15)
    {
        return $this->companyRepository->paginate($perPage);
    }

    public function getCompanyById(int $id)
    {
        return Company::with(['contacts', 'leads', 'deals'])->findOrFail($id);
    }

    public function createCompany(array $data): Company
    {
        return $this->companyRepository->create($data);
    }

    public function updateCompany(int $id, array $data): Company
    {
        return $this->companyRepository->update($id, $data);
    }

    public function deleteCompany(int $id): bool
    {
        return $this->companyRepository->delete($id);
    }

    public function searchCompanies(string $query, int $perPage = 15)
    {
        return $this->companyRepository->search($query, $perPage);
    }
}
