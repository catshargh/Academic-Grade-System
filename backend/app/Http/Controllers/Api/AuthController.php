<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\StudentProfile;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    use ApiResponse;

    public function register(RegisterRequest $request): JsonResponse
    {
        $user = DB::transaction(function () use ($request): User {
            $role = $request->input('role', 'student');

            $user = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
                'role' => $role,
                'status' => 'pending',
            ]);

            if ($role === 'student') {
                StudentProfile::create([
                    'user_id' => $user->id,
                    'student_code' => $request->input('student_code'),
                    'faculty' => $request->input('faculty'),
                    'major' => $request->input('major'),
                    'curriculum_year' => $request->input('curriculum_year'),
                ]);
            }

            if ($role === 'teacher') {
                TeacherProfile::create([
                    'user_id' => $user->id,
                    'teacher_code' => $request->input('teacher_code'),
                    'department' => $request->input('department'),
                ]);
            }

            return $user->load(['studentProfile', 'teacherProfile']);
        });

        return $this->success(new UserResource($user), 'Registration submitted for approval.', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $identifier = trim((string) $request->input('email'));
        $normalizedIdentifier = Str::lower($identifier);

        $user = User::with(['studentProfile', 'teacherProfile'])
            ->where(function ($query) use ($identifier, $normalizedIdentifier): void {
                $query->whereRaw('LOWER(email) = ?', [$normalizedIdentifier])
                    ->orWhereRaw('LOWER(name) = ?', [$normalizedIdentifier])
                    ->orWhereHas('studentProfile', function ($query) use ($normalizedIdentifier): void {
                        $query->whereRaw('LOWER(student_code) = ?', [$normalizedIdentifier]);
                    })
                    ->orWhereHas('teacherProfile', function ($query) use ($normalizedIdentifier): void {
                        $query->whereRaw('LOWER(teacher_code) = ?', [$normalizedIdentifier]);
                    });

                if (! str_contains($identifier, '@')) {
                    $this->orWhereEmailUsername($query, $normalizedIdentifier);
                }
            })
            ->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return $this->error('Invalid credentials.', [], 422);
        }

        if ($user->status !== 'approved') {
            return $this->error('Your account is not approved.', [], 403);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return $this->success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => new UserResource($user),
        ], 'Login successful.');
    }

    private function orWhereEmailUsername($query, string $normalizedIdentifier): void
    {
        $emailUsernameExpression = match (DB::connection()->getDriverName()) {
            'pgsql' => "split_part(email, '@', 1)",
            'mysql', 'mariadb' => "SUBSTRING_INDEX(email, '@', 1)",
            'sqlsrv' => "LEFT(email, CHARINDEX('@', email + '@') - 1)",
            default => "substr(email, 1, instr(email, '@') - 1)",
        };

        $query->orWhereRaw("LOWER($emailUsernameExpression) = ?", [$normalizedIdentifier]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return $this->success(null, 'Logout successful.');
    }

    public function me(Request $request): JsonResponse
    {
        return $this->success(
            new UserResource($request->user()->load(['studentProfile', 'teacherProfile'])),
            'Current user retrieved.'
        );
    }
}
