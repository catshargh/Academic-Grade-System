<?php

namespace App\Policies;

use App\Models\Enrollment;
use App\Models\User;

class EnrollmentPolicy
{
    public function view(User $user, Enrollment $enrollment): bool
    {
        return $user->role === 'admin'
            || (int) $enrollment->student_id === (int) $user->id
            || ($user->role === 'teacher' && $enrollment->courseSection?->hasTeacher($user));
    }
}
