<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DealResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'value' => (float) $this->value,
            'stage' => $this->stage,
            'probability' => (int) $this->probability,
            'weighted_value' => $this->weighted_value,
            'expected_close_date' => $this->expected_close_date?->format('Y-m-d'),
            'actual_close_date' => $this->actual_close_date?->format('Y-m-d'),
            'assigned_user' => $this->whenLoaded('assignedUser', fn() => [
                'id' => $this->assignedUser->id,
                'name' => $this->assignedUser->name,
            ]),
            'contact' => new ContactResource($this->whenLoaded('contact')),
            'company' => new CompanyResource($this->whenLoaded('company')),
            'lead' => $this->whenLoaded('lead', fn() => [
                'id' => $this->lead->id,
                'title' => $this->lead->title,
            ]),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
