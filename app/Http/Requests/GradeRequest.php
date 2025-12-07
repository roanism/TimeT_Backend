<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,student_id',
            'task_id' => 'required|exists:tasks,task_id',
            'score' => 'nullable|numeric|min:0|max:100',
            'remarks' => 'nullable|string',
        ];
    }
}
