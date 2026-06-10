<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\ScoreComponentRequest;
use App\Http\Resources\ScoreComponentResource;
use App\Models\CourseSection;
use App\Models\ScoreComponent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScoreComponentController extends Controller
{
    use ApiResponse;

    public function store(ScoreComponentRequest $request, CourseSection $courseSection): JsonResponse
    {
        if (! $courseSection->hasTeacher($request->user())) {
            return $this->error('You can only manage your assigned course sections.', [], 403);
        }

        if ($courseSection->gradesAreLocked()) {
            return $this->error('Grades are submitted and locked for this course section.', [], 409);
        }

        $component = $courseSection->scoreComponents()->create($request->validated());

        return $this->success(new ScoreComponentResource($component), 'Score component created.', 201);
    }

    public function update(ScoreComponentRequest $request, ScoreComponent $scoreComponent): JsonResponse
    {
        $scoreComponent->load('courseSection');

        if (! $scoreComponent->courseSection->hasTeacher($request->user())) {
            return $this->error('You can only manage your assigned course sections.', [], 403);
        }

        if ($scoreComponent->courseSection->gradesAreLocked()) {
            return $this->error('Grades are submitted and locked for this course section.', [], 409);
        }

        $scoreComponent->update($request->validated());

        return $this->success(new ScoreComponentResource($scoreComponent->refresh()), 'Score component updated.');
    }

    public function destroy(Request $request, ScoreComponent $scoreComponent): JsonResponse
    {
        $scoreComponent->load('courseSection');

        if (! $scoreComponent->courseSection->hasTeacher($request->user())) {
            return $this->error('You can only manage your assigned course sections.', [], 403);
        }

        if ($scoreComponent->courseSection->gradesAreLocked()) {
            return $this->error('Grades are submitted and locked for this course section.', [], 409);
        }

        $scoreComponent->delete();

        return $this->success(null, 'Score component deleted.');
    }
}
