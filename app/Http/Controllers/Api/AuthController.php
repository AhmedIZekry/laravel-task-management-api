<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * API authentication controller.
 *
 * Responsible for issuing and revoking Sanctum API tokens.
 */
class AuthController extends Controller
{
    /**
     * Issue a Sanctum token for API access.
     *
     * Validates the provided credentials (email/password) and, if valid,
     * returns a personal access token along with basic user information.
     *
     * Endpoint: POST /api/login
     *
     * Expected payload:
     * - email    : required, valid email
     * - password : required
     *
     * Response (200):
     * - token : string
     * - user  : { id, name, email, role }
     *
     * @param  Request  $request
     * @return JsonResponse
     *
     * @throws ValidationException if credentials are invalid.
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Create a personal access token (stateless)
        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role->value,
            ],
        ]);
    }

    /**
     * Revoke all tokens of the current authenticated user.
     *
     * This logs the user out from all API clients that use Sanctum tokens.
     *
     * Endpoint: POST /api/logout
     *
     * Requirements:
     * - The request must be authenticated via Sanctum (auth:sanctum middleware).
     *
     * Response (200):
     * - message : "Logged out successfully"
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user) {
            $user->tokens()->delete();
        }

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
}
