<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use App\Notifications\WelcomeNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @OA\Tag(name="Users", description="User management (admin only)")
 */
class UserController extends Controller
{
    /**
     * @OA\Get(
     *     path="/users",
     *     tags={"Users"},
     *     summary="List users",
     *     description="Admin only. Supports ?role= and ?q= filters.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="role", in="query", @OA\Schema(type="string", enum={"admin","librarian","member"})),
     *     @OA\Parameter(name="q", in="query", description="Search by name, email, or member ID", @OA\Schema(type="string")),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer", default=1)),
     *     @OA\Response(response=200, description="Paginated user list")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = User::query();

        if ($role = $request->query('role')) {
            $query->where('role', $role);
        }

        if ($search = $request->query('q')) {
            $query->where(fn($q) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('member_id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
            );
        }

        return response()->json($query->paginate(20)->through(fn($u) => $this->formatUser($u)));
    }

    /**
     * @OA\Post(
     *     path="/users",
     *     tags={"Users"},
     *     summary="Create a user",
     *     description="Admin only. A welcome email is sent if the user has an email address.",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(required=true,
     *         @OA\JsonContent(
     *             required={"name","role"},
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="email", type="string", format="email"),
     *             @OA\Property(property="member_id", type="string"),
     *             @OA\Property(property="role", type="string", enum={"admin","librarian","member"}),
     *             @OA\Property(property="password", type="string", format="password"),
     *             @OA\Property(property="mobile", type="string"),
     *             @OA\Property(property="address", type="string"),
     *             @OA\Property(property="department", type="string")
     *         )
     *     ),
     *     @OA\Response(response=201, description="User created"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['must_change_password'] = true;

        $user = User::create($data);

        if ($user->email) {
            $user->notify(new WelcomeNotification());
        }

        return response()->json($this->formatUser($user), 201);
    }

    /**
     * @OA\Get(
     *     path="/users/{id}",
     *     tags={"Users"},
     *     summary="Get a user",
     *     description="Admin only.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="User detail"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(User $user): JsonResponse
    {
        return response()->json($this->formatUser($user));
    }

    /**
     * @OA\Put(
     *     path="/users/{id}",
     *     tags={"Users"},
     *     summary="Update a user",
     *     description="Admin only.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(@OA\JsonContent(
     *         @OA\Property(property="name", type="string"),
     *         @OA\Property(property="role", type="string"),
     *         @OA\Property(property="mobile", type="string"),
     *         @OA\Property(property="address", type="string"),
     *         @OA\Property(property="department", type="string")
     *     )),
     *     @OA\Response(response=200, description="Updated user")
     * )
     */
    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $user->update($request->validated());
        return response()->json($this->formatUser($user->fresh()));
    }

    /**
     * @OA\Delete(
     *     path="/users/{id}",
     *     tags={"Users"},
     *     summary="Delete a user",
     *     description="Admin only. Cannot delete yourself or a user with active loans.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=204, description="Deleted"),
     *     @OA\Response(response=422, description="Cannot delete self or user with active loans")
     * )
     */
    public function destroy(User $user, Request $request): JsonResponse
    {
        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'Cannot delete your own account.'], 422);
        }

        if ($user->activeLoans()->exists()) {
            return response()->json(['message' => 'User has active loans. Return books first.'], 422);
        }

        $user->delete();
        return response()->json(null, 204);
    }

    private function formatUser(User $user): array
    {
        return $user->only('id', 'member_id', 'name', 'email', 'mobile', 'address', 'department', 'role', 'created_at');
    }
}
