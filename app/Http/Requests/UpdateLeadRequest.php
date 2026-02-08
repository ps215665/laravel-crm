<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:new,contacted,qualified,proposal,won,lost',
            'value' => 'nullable|numeric|min:0',
            'source' => 'nullable|in:website,referral,cold_call,social_media,email,other',
            'assigned_to' => 'nullable|exists:users,id',
            'contact_id' => 'nullable|exists:contacts,id',
            'company_id' => 'nullable|exists:companies,id',
            'expected_close_date' => 'nullable|date',
        ];
    }
}
