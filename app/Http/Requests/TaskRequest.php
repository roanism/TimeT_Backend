<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_request_id' => 'nullable|exists:service_requests,service_request_id',
            'event_id' => 'nullable|exists:events,event_id',
            'task_name' => 'required|string|max:150',
            'status' => 'required|in:Pending,Ongoing,Completed',
        ];
    }
}
