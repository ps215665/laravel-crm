<?php

namespace App\Repositories\Interfaces;

interface CompanyRepositoryInterface extends BaseRepositoryInterface
{
    public function search(string $query, int $perPage = 15);
    public function getWithContactsCount(int $perPage = 15);
}
