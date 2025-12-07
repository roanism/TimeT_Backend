<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // handle authorization via middleware instead
    }

    public function rules(): array
    {
        return [
            'email' => 'required|string|max:50|unique:users,username,' . $this->user_id . ',user_id',
            'password' => $this->isMethod('post') ? 'required|min:6' : 'nullable|min:6',
            'role' => 'required|in:admin,student',
        ];
    }
}
