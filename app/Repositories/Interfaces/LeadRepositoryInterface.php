<?php

namespace App\Repositories\Interfaces;

interface LeadRepositoryInterface extends BaseRepositoryInterface
{
    public function getByStatus(string $status, int $perPage = 15);
    public function getByAssignedUser(int $userId, int $perPage = 15);
    public function getBySource(string $source, int $perPage = 15);
    public function getPipelineStats(): array;
    public function getRecentLeads(int $limit = 10);
}
