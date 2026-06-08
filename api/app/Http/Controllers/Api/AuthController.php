<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * @OA\Tag(name="Auth", description="Authentication and profile management")
 */
class AuthController extends Controller
{
    /**
     * @OA\Post(
     *     path="/auth/login",
     *     tags={"Auth"},
     *     summary="Login",
     *     description="Authenticate with email/member_id and password. Returns a Sanctum bearer token.",
     *     @OA\RequestBody(required=true,
     *         @OA\JsonContent(
     *             required={"username","password"},
     *             @OA\Property(property="username", type="string", example="admin@lms.local", description="Email or member ID"),
     *             @OA\Property(property="password", type="string", format="password", example="secret")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Login successful",
     *         @OA\JsonContent(
     *             @OA\Property(property="token", type="string"),
     *             @OA\Property(property="user", type="object",
     *                 @OA\Property(property="id", type="integer"),
     *                 @OA\Property(property="name", type="string"),
     *                 @OA\Property(property="email", type="string"),
     *                 @OA\Property(property="member_id", type="string"),
     *                 @OA\Property(property="role", type="string", enum={"admin","librarian","member"}),
     *                 @OA\Property(property="must_change_password", type="boolean")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=422, description="Invalid credentials"),
     *     @OA\Response(response=429, description="Too many attempts")
     * )
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $key = 'login:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'message' => "Too many login attempts. Try again in {$seconds} seconds.",
            ], 429);
        }

        $user = User::where('email', $request->username)
            ->orWhere('member_id', $request->username)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages([
                'username' => ['The provided credentials are incorrect.'],
            ]);
        }

        RateLimiter::clear($key);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'                  => $user->id,
                'name'                => $user->name,
                'email'               => $user->email,
                'member_id'           => $user->member_id,
                'role'                => $user->role,
                'must_change_password' => $user->must_change_password,
            ],
        ]);
    }

    /**
     * @OA\Post(
     *     path="/auth/logout",
     *     tags={"Auth"},
     *     summary="Logout",
     *     security={{"sanctum":{}}},
     *     @OA\Response(response=200, description="Logged out",
     *         @OA\JsonContent(@OA\Property(property="message", type="string", example="Logged out."))
     *     )
     * )
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out.']);
    }

    /**
     * @OA\Get(
     *     path="/auth/me",
     *     tags={"Auth"},
     *     summary="Get current user",
     *     security={{"sanctum":{}}},
     *     @OA\Response(response=200, description="Current user profile",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer"),
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="email", type="string"),
     *             @OA\Property(property="member_id", type="string"),
     *             @OA\Property(property="role", type="string"),
     *             @OA\Property(property="mobile", type="string"),
     *             @OA\Property(property="address", type="string"),
     *             @OA\Property(property="department", type="string"),
     *             @OA\Property(property="must_change_password", type="boolean")
     *         )
     *     )
     * )
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json($request->user()->only(
            'id', 'name', 'email', 'member_id', 'role',
            'mobile', 'address', 'department', 'must_change_password'
        ));
    }

    /**
     * @OA\Post(
     *     path="/auth/change-password",
     *     tags={"Auth"},
     *     summary="Change password",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(required=true,
     *         @OA\JsonContent(
     *             required={"password","password_confirmation"},
     *             @OA\Property(property="password", type="string", format="password"),
     *             @OA\Property(property="password_confirmation", type="string", format="password")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Password updated",
     *         @OA\JsonContent(@OA\Property(property="message", type="string", example="Password updated."))
     *     )
     * )
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $request->user()->update(['password' => Hash::make($request->password), 'must_change_password' => false]);
        return response()->json(['message' => 'Password updated.']);
    }

    /**
     * @OA\Post(
     *     path="/auth/forgot-password",
     *     tags={"Auth"},
     *     summary="Send password reset link",
     *     @OA\RequestBody(required=true,
     *         @OA\JsonContent(
     *             required={"email"},
     *             @OA\Property(property="email", type="string", format="email")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Reset link sent",
     *         @OA\JsonContent(@OA\Property(property="message", type="string"))
     *     )
     * )
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $status = Password::sendResetLink($request->only('email'));

        return response()->json(['message' => __($status)]);
    }

    /**
     * @OA\Put(
     *     path="/profile",
     *     tags={"Auth"},
     *     summary="Update own profile",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="mobile", type="string"),
     *             @OA\Property(property="address", type="string"),
     *             @OA\Property(property="department", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Updated profile")
     * )
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'       => ['sometimes', 'required', 'string', 'max:200'],
            'mobile'     => ['nullable', 'string', 'max:20'],
            'address'    => ['nullable', 'string', 'max:300'],
            'department' => ['nullable', 'string', 'max:100'],
        ]);

        $request->user()->update($data);

        return response()->json($request->user()->fresh()->only(
            'id', 'name', 'email', 'member_id', 'role', 'mobile', 'address', 'department'
        ));
    }
}
