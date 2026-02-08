<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pending,in_progress,completed,cancelled',
            'priority' => 'sometimes|in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
            'reminder_at' => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id',
            'taskable_type' => 'nullable|string|in:lead,deal,contact',
            'taskable_id' => 'nullable|integer',
        ];
    }
}
