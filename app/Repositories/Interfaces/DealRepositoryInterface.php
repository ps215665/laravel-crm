<?php

namespace App\Repositories\Interfaces;

interface DealRepositoryInterface extends BaseRepositoryInterface
{
    public function getByStage(string $stage, int $perPage = 15);
    public function getByAssignedUser(int $userId, int $perPage = 15);
    public function getPipelineStats(): array;
    public function getRevenueByMonth(int $year): array;
}
