<?php

namespace App\Services;

use App\Repositories\Interfaces\TaskRepositoryInterface;
use App\Models\Task;
use App\Notifications\TaskReminderNotification;

class TaskService
{
    public function __construct(private TaskRepositoryInterface $taskRepository) {}

    public function getAllTasks(int $perPage = 15)
    {
        return $this->taskRepository->paginate($perPage);
    }

    public function getTaskById(int $id)
    {
        return Task::with(['assignedUser', 'creator', 'taskable'])->findOrFail($id);
    }

    public function createTask(array $data): Task
    {
        return $this->taskRepository->create($data);
    }

    public function updateTask(int $id, array $data): Task
    {
        return $this->taskRepository->update($id, $data);
    }

    public function deleteTask(int $id): bool
    {
        return $this->taskRepository->delete($id);
    }

    public function getTasksByUser(int $userId, int $perPage = 15)
    {
        return $this->taskRepository->getByAssignedUser($userId, $perPage);
    }

    public function getOverdueTasks(int $perPage = 15)
    {
        return $this->taskRepository->getOverdue($perPage);
    }

    public function getUpcomingTasks(int $days = 7, int $perPage = 15)
    {
        return $this->taskRepository->getUpcoming($days, $perPage);
    }

    public function completeTask(Task $task): Task
    {
        $task->update(['status' => 'completed']);
        return $task->fresh();
    }

    public function sendDueReminders(): int
    {
        $tasks = $this->taskRepository->getDueReminders();
        $count = 0;

        foreach ($tasks as $task) {
            if ($task->assignedUser) {
                $task->assignedUser->notify(new TaskReminderNotification($task));
                $task->update(['reminder_at' => null]); // Clear reminder after sending
                $count++;
            }
        }

        return $count;
    }
}
