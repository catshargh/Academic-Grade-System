<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\GradeScaleRequest;
use App\Models\GradeScale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GradeScaleController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        return $this->success(GradeScale::orderBy('id')->paginate((int) $request->input('per_page', 50)), 'Grade scales retrieved.');
    }

    public function store(GradeScaleRequest $request): JsonResponse
    {
        return $this->success(GradeScale::create($request->validated()), 'Grade scale created.', 201);
    }

    public function show(GradeScale $gradeScale): JsonResponse
    {
        return $this->success($gradeScale, 'Grade scale retrieved.');
    }

    public function update(GradeScaleRequest $request, GradeScale $gradeScale): JsonResponse
    {
        $gradeScale->update($request->validated());

        return $this->success($gradeScale->refresh(), 'Grade scale updated.');
    }

    public function destroy(GradeScale $gradeScale): JsonResponse
    {
        $gradeScale->delete();

        return $this->success(null, 'Grade scale deleted.');
    }
}
