<?php

namespace App\Policies;

use App\Models\CourseSection;
use App\Models\User;

class CourseSectionPolicy
{
    public function view(User $user, CourseSection $courseSection): bool
    {
        return $user->role === 'admin'
            || ($user->role === 'teacher' && $courseSection->hasTeacher($user));
    }

    public function manageScores(User $user, CourseSection $courseSection): bool
    {
        return $user->role === 'teacher'
            && $courseSection->hasTeacher($user)
            && ! $courseSection->gradesAreLocked();
    }

    public function submitGrades(User $user, CourseSection $courseSection): bool
    {
        return $user->role === 'teacher'
            && $courseSection->hasTeacher($user)
            && ! $courseSection->gradesAreLocked();
    }

    public function unlockGrades(User $user, CourseSection $courseSection): bool
    {
        return $user->role === 'admin';
    }
}
