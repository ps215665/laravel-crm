<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeadResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'value' => (float) $this->value,
            'source' => $this->source,
            'ai_score' => $this->ai_score,
            'expected_close_date' => $this->expected_close_date?->format('Y-m-d'),
            'last_contacted_at' => $this->last_contacted_at?->toISOString(),
            'assigned_user' => $this->whenLoaded('assignedUser', fn() => [
                'id' => $this->assignedUser->id,
                'name' => $this->assignedUser->name,
            ]),
            'contact' => new ContactResource($this->whenLoaded('contact')),
            'company' => new CompanyResource($this->whenLoaded('company')),
            'notes_count' => $this->whenCounted('notes'),
            'notes' => LeadNoteResource::collection($this->whenLoaded('notes')),
            'attachments' => $this->whenLoaded('attachments'),
            'tasks_count' => $this->whenCounted('tasks'),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
