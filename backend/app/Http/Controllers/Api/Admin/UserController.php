<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $users = User::query()
            ->with(['studentProfile', 'teacherProfile'])
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->input('role')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->orderBy('name')
            ->paginate((int) $request->input('per_page', 15));

        return $this->success(UserResource::collection($users), 'Users retrieved.');
    }

    public function approve(User $user): JsonResponse
    {
        $user->update(['status' => 'approved']);

        return $this->success(new UserResource($user->load(['studentProfile', 'teacherProfile'])), 'User approved.');
    }

    public function reject(User $user): JsonResponse
    {
        $user->update(['status' => 'rejected']);

        return $this->success(new UserResource($user->load(['studentProfile', 'teacherProfile'])), 'User rejected.');
    }
}
