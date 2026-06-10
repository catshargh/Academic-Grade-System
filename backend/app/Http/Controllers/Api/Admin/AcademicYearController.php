<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\AcademicYearRequest;
use App\Models\AcademicYear;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        return $this->success(
            AcademicYear::with('semesters')->orderByDesc('year_name')->paginate((int) $request->input('per_page', 15)),
            'Academic years retrieved.'
        );
    }

    public function store(AcademicYearRequest $request): JsonResponse
    {
        $academicYear = AcademicYear::create($request->validated());

        return $this->success($academicYear, 'Academic year created.', 201);
    }

    public function show(AcademicYear $academicYear): JsonResponse
    {
        return $this->success($academicYear->load('semesters'), 'Academic year retrieved.');
    }

    public function update(AcademicYearRequest $request, AcademicYear $academicYear): JsonResponse
    {
        $academicYear->update($request->validated());

        return $this->success($academicYear->refresh(), 'Academic year updated.');
    }

    public function destroy(AcademicYear $academicYear): JsonResponse
    {
        $academicYear->delete();

        return $this->success(null, 'Academic year deleted.');
    }
}
