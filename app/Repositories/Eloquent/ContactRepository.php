<?php

namespace App\Repositories\Eloquent;

use App\Models\Contact;
use App\Repositories\Interfaces\ContactRepositoryInterface;

class ContactRepository extends BaseRepository implements ContactRepositoryInterface
{
    public function __construct(Contact $model)
    {
        parent::__construct($model);
    }

    public function getByCompany(int $companyId, int $perPage = 15)
    {
        return $this->model->where('company_id', $companyId)
            ->with('company')
            ->latest()
            ->paginate($perPage);
    }

    public function search(string $query, int $perPage = 15)
    {
        return $this->model->where(function ($q) use ($query) {
            $q->where('first_name', 'like', "%{$query}%")
              ->orWhere('last_name', 'like', "%{$query}%")
              ->orWhere('email', 'like', "%{$query}%")
              ->orWhere('phone', 'like', "%{$query}%");
        })
        ->with('company')
        ->latest()
        ->paginate($perPage);
    }

    public function paginate(int $perPage = 15, array $columns = ['*']): \Illuminate\Pagination\LengthAwarePaginator
    {
        return $this->model->with('company')->latest()->paginate($perPage, $columns);
    }
}
