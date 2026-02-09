<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskController extends Controller
{
    public function __construct(private TaskService $taskService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = $request->input('per_page', 15);

        if ($request->has('assigned_to')) {
            $tasks = $this->taskService->getTasksByUser($request->assigned_to, $perPage);
        } elseif ($request->has('overdue')) {
            $tasks = $this->taskService->getOverdueTasks($perPage);
        } elseif ($request->has('upcoming')) {
            $tasks = $this->taskService->getUpcomingTasks((int) $request->input('days', 7), $perPage);
        } else {
            $tasks = $this->taskService->getAllTasks($perPage);
        }

        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        // Map taskable type string to model class
        if (isset($data['taskable_type'])) {
            $typeMap = [
                'lead' => \App\Models\Lead::class,
                'deal' => \App\Models\Deal::class,
                'contact' => \App\Models\Contact::class,
            ];
            $data['taskable_type'] = $typeMap[$data['taskable_type']] ?? null;
        }

        $task = $this->taskService->createTask($data);

        return response()->json([
            'message' => 'Task created successfully',
            'data' => new TaskResource($task->load(['assignedUser', 'creator'])),
        ], 201);
    }

    public function show(int $id): TaskResource
    {
        return new TaskResource($this->taskService->getTaskById($id));
    }

    public function update(StoreTaskRequest $request, int $id): JsonResponse
    {
        $data = $request->validated();

        if (isset($data['taskable_type'])) {
            $typeMap = [
                'lead' => \App\Models\Lead::class,
                'deal' => \App\Models\Deal::class,
                'contact' => \App\Models\Contact::class,
            ];
            $data['taskable_type'] = $typeMap[$data['taskable_type']] ?? null;
        }

        $task = $this->taskService->updateTask($id, $data);

        return response()->json([
            'message' => 'Task updated successfully',
            'data' => new TaskResource($task->load(['assignedUser', 'creator'])),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->taskService->deleteTask($id);
        return response()->json(['message' => 'Task deleted successfully']);
    }

    public function complete(Task $task): JsonResponse
    {
        $task = $this->taskService->completeTask($task);

        return response()->json([
            'message' => 'Task completed',
            'data' => new TaskResource($task),
        ]);
    }
}
