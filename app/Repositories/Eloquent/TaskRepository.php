<?php

namespace App\Repositories\Eloquent;

use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use Carbon\Carbon;

class TaskRepository extends BaseRepository implements TaskRepositoryInterface
{
    public function __construct(Task $model)
    {
        parent::__construct($model);
    }

    public function getByAssignedUser(int $userId, int $perPage = 15)
    {
        return $this->model->where('assigned_to', $userId)
            ->with(['assignedUser', 'creator', 'taskable'])
            ->latest()
            ->paginate($perPage);
    }

    public function getOverdue(int $perPage = 15)
    {
        return $this->model->where('due_date', '<', Carbon::now())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->with(['assignedUser', 'creator', 'taskable'])
            ->orderBy('due_date')
            ->paginate($perPage);
    }

    public function getUpcoming(int $days = 7, int $perPage = 15)
    {
        return $this->model->whereBetween('due_date', [Carbon::now(), Carbon::now()->addDays($days)])
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->with(['assignedUser', 'creator', 'taskable'])
            ->orderBy('due_date')
            ->paginate($perPage);
    }

    public function getDueReminders()
    {
        return $this->model->where('reminder_at', '<=', Carbon::now())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->with(['assignedUser', 'creator'])
            ->get();
    }

    public function paginate(int $perPage = 15, array $columns = ['*']): \Illuminate\Pagination\LengthAwarePaginator
    {
        return $this->model->with(['assignedUser', 'creator', 'taskable'])
            ->latest()
            ->paginate($perPage, $columns);
    }
}
