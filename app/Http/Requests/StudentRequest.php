<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,user_id',
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:students,email,' . $this->student_id . ',student_id',
            'contact_number' => 'nullable|string|max:30',
            'course' => 'nullable|string|max:50',
            'year' => 'nullable|string|max:10',
            'program' => 'nullable|string|max:100',
            'address' => 'nullable|string',
        ];
    }
}
