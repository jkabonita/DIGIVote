<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'max:80', 'unique:users,username,' . $this->route('user')?->id],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $this->route('user')?->id],
            'student_id' => ['required', 'string', 'max:20', 'unique:users,student_id,' . $this->route('user')?->id],
            'college_id' => ['required', 'integer', 'exists:colleges,id'],
            'role' => ['required', 'in:admin,voter'],
            'password' => ['nullable', 'string', 'min:6'],
        ];
    }
}
