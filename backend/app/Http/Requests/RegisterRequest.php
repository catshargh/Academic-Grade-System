<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rules\Password;

class RegisterRequest extends ApiFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'in:teacher,student'],
            'student_code' => ['required_if:role,student', 'nullable', 'string', 'max:255', 'unique:student_profiles,student_code'],
            'faculty' => ['required_if:role,student', 'nullable', 'string', 'max:255'],
            'major' => ['required_if:role,student', 'nullable', 'string', 'max:255'],
            'curriculum_year' => ['required_if:role,student', 'nullable', 'string', 'max:255'],
            'teacher_code' => ['required_if:role,teacher', 'nullable', 'string', 'max:255', 'unique:teacher_profiles,teacher_code'],
            'department' => ['required_if:role,teacher', 'nullable', 'string', 'max:255'],
        ];
    }
}
