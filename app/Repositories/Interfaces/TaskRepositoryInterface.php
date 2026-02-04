<?php

namespace App\Repositories\Interfaces;

interface TaskRepositoryInterface extends BaseRepositoryInterface
{
    public function getByAssignedUser(int $userId, int $perPage = 15);
    public function getOverdue(int $perPage = 15);
    public function getUpcoming(int $days = 7, int $perPage = 15);
    public function getDueReminders();
}
