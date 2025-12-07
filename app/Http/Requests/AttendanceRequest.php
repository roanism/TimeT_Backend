<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,student_id',
            'event_id' => 'required|exists:events,event_id',
            'date' => 'required|date',
            'status' => 'required|in:Present,Absent,Excused',
        ];
    }
}
