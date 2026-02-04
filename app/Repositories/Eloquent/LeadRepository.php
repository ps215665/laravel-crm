<?php

namespace App\Repositories\Eloquent;

use App\Models\Lead;
use App\Repositories\Interfaces\LeadRepositoryInterface;
use Illuminate\Support\Facades\DB;

class LeadRepository extends BaseRepository implements LeadRepositoryInterface
{
    public function __construct(Lead $model)
    {
        parent::__construct($model);
    }

    public function getByStatus(string $status, int $perPage = 15)
    {
        return $this->model->where('status', $status)
            ->with(['assignedUser', 'contact', 'company'])
            ->latest()
            ->paginate($perPage);
    }

    public function getByAssignedUser(int $userId, int $perPage = 15)
    {
        return $this->model->where('assigned_to', $userId)
            ->with(['contact', 'company'])
            ->latest()
            ->paginate($perPage);
    }

    public function getBySource(string $source, int $perPage = 15)
    {
        return $this->model->where('source', $source)
            ->with(['assignedUser', 'contact', 'company'])
            ->latest()
            ->paginate($perPage);
    }

    public function getPipelineStats(): array
    {
        return $this->model->select('status', DB::raw('COUNT(*) as count'), DB::raw('SUM(value) as total_value'))
            ->groupBy('status')
            ->get()
            ->keyBy('status')
            ->toArray();
    }

    public function getRecentLeads(int $limit = 10)
    {
        return $this->model->with(['assignedUser', 'contact', 'company'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function paginate(int $perPage = 15, array $columns = ['*']): \Illuminate\Pagination\LengthAwarePaginator
    {
        return $this->model->with(['assignedUser', 'contact', 'company'])
            ->latest()
            ->paginate($perPage, $columns);
    }
}
