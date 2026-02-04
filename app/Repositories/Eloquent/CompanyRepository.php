<?php

namespace App\Repositories\Eloquent;

use App\Models\Company;
use App\Repositories\Interfaces\CompanyRepositoryInterface;

class CompanyRepository extends BaseRepository implements CompanyRepositoryInterface
{
    public function __construct(Company $model)
    {
        parent::__construct($model);
    }

    public function search(string $query, int $perPage = 15)
    {
        return $this->model->where(function ($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
              ->orWhere('industry', 'like', "%{$query}%")
              ->orWhere('email', 'like', "%{$query}%");
        })
        ->withCount('contacts')
        ->latest()
        ->paginate($perPage);
    }

    public function getWithContactsCount(int $perPage = 15)
    {
        return $this->model->withCount(['contacts', 'leads', 'deals'])
            ->latest()
            ->paginate($perPage);
    }

    public function paginate(int $perPage = 15, array $columns = ['*']): \Illuminate\Pagination\LengthAwarePaginator
    {
        return $this->model->withCount(['contacts', 'leads', 'deals'])->latest()->paginate($perPage, $columns);
    }
}
