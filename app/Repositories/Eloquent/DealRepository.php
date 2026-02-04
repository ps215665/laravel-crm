<?php

namespace App\Repositories\Eloquent;

use App\Models\Deal;
use App\Repositories\Interfaces\DealRepositoryInterface;
use Illuminate\Support\Facades\DB;

class DealRepository extends BaseRepository implements DealRepositoryInterface
{
    public function __construct(Deal $model)
    {
        parent::__construct($model);
    }

    public function getByStage(string $stage, int $perPage = 15)
    {
        return $this->model->where('stage', $stage)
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

    public function getPipelineStats(): array
    {
        return $this->model->select('stage', DB::raw('COUNT(*) as count'), DB::raw('SUM(value) as total_value'))
            ->groupBy('stage')
            ->get()
            ->keyBy('stage')
            ->toArray();
    }

    public function getRevenueByMonth(int $year): array
    {
        return $this->model->where('stage', 'closed_won')
            ->whereYear('actual_close_date', $year)
            ->select(
                DB::raw('MONTH(actual_close_date) as month'),
                DB::raw('SUM(value) as revenue'),
                DB::raw('COUNT(*) as deals_count')
            )
            ->groupBy(DB::raw('MONTH(actual_close_date)'))
            ->orderBy('month')
            ->get()
            ->toArray();
    }

    public function paginate(int $perPage = 15, array $columns = ['*']): \Illuminate\Pagination\LengthAwarePaginator
    {
        return $this->model->with(['assignedUser', 'contact', 'company'])
            ->latest()
            ->paginate($perPage, $columns);
    }
}
