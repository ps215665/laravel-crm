<?php

namespace App\Repositories\Interfaces;

interface ContactRepositoryInterface extends BaseRepositoryInterface
{
    public function getByCompany(int $companyId, int $perPage = 15);
    public function search(string $query, int $perPage = 15);
}
