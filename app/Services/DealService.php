<?php

namespace App\Services;

use App\Repositories\Interfaces\DealRepositoryInterface;
use App\Models\Deal;
use Illuminate\Support\Facades\Cache;

class DealService
{
    public function __construct(private DealRepositoryInterface $dealRepository) {}

    public function getAllDeals(int $perPage = 15)
    {
        return $this->dealRepository->paginate($perPage);
    }

    public function getDealById(int $id)
    {
        return Deal::with(['assignedUser', 'contact', 'company', 'lead', 'tasks'])->findOrFail($id);
    }

    public function createDeal(array $data): Deal
    {
        $deal = $this->dealRepository->create($data);
        $this->clearDealCache();
        return $deal->fresh(['assignedUser', 'contact', 'company']);
    }

    public function updateDeal(int $id, array $data): Deal
    {
        $deal = $this->dealRepository->update($id, $data);

        if (isset($data['stage']) && in_array($data['stage'], ['closed_won', 'closed_lost'])) {
            $deal->update(['actual_close_date' => now()]);
        }

        $this->clearDealCache();
        return $deal->fresh(['assignedUser', 'contact', 'company']);
    }

    public function deleteDeal(int $id): bool
    {
        $result = $this->dealRepository->delete($id);
        $this->clearDealCache();
        return $result;
    }

    public function getPipelineStats(): array
    {
        return Cache::remember('deal_pipeline_stats', 300, function () {
            return $this->dealRepository->getPipelineStats();
        });
    }

    public function getRevenueByMonth(int $year): array
    {
        return Cache::remember("revenue_by_month_{$year}", 300, function () use ($year) {
            return $this->dealRepository->getRevenueByMonth($year);
        });
    }

    private function clearDealCache(): void
    {
        Cache::forget('deal_pipeline_stats');
        Cache::forget('revenue_by_month_' . date('Y'));
        Cache::forget('dashboard_stats');
    }
}
